@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <div class="row">
        
            
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Floor List  </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" id="floor_id" name="floor_id" required="required">
                                                    <option value="">~~ Select Floor~~ </option>
                                                    <?php 
                                                        $floors = DB::table('floor_masters')->where('status',1)->get();
                                                        foreach($floors as $floor){
                                                    ?>
                                                    <option value="<?php echo $floor->id;?>" <?php if($row->floor_master_id==$floor->id){ echo "selected";}?> ><?php echo $floor->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Dependent Ward  </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" id="sub_ward_id" name="sub_ward_id" required="required">
                                                    <option value="">~~ Dependent Ward~~ </option>
                                                    <?php 
                                                        $sub_wards = DB::table('sub_wards')->where('status',1)->get();
                                                        foreach($sub_wards as $sub_ward){
                                                    ?>
                                                    <option value="<?php echo $sub_ward->id;?>" <?php if($row->sub_ward_id==$sub_ward->id){ echo "selected";}?>  ><?php echo $sub_ward->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Unit  </label>
                                            <div class="col-sm-7">
                                                <select class="form-control" id="unit_id" name="unit_id" required="required">
                                                    <option value="">~~ Select Unit~~ </option>
                                                    <?php 
                                                        $doctor_units = DB::table('doctor_units')->where('status',1)->get();
                                                        foreach($doctor_units as $doctor_unit){
                                                    ?>
                                                    <option value="<?php echo $doctor_unit->id;?>" <?php if($row->sub_ward_id==$doctor_unit->id){ echo "selected";}?>  ><?php echo $doctor_unit->unit_name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-5 control-label">Bed number  </label>
                                            <div class="col-sm-7">
                                                <input type="text" class="form-control" id="bed_number" name="bed_number"  value="{{@$row->bed_number}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-12 control-label">External &nbsp; <input type="checkbox" id="external" name="external" value="external"> </label>
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-12 control-label">Status  &nbsp; <input type="checkbox" <?php if($row->status==1){echo "checked";}?>   value="1" name="status"></label>
                                        </div>
                                    </div>
                                    <div class="col-lg-9 col-md-9 col-sm-9 col-xs-9"></div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                        <div class="form-group row">
                                            <div class="col-sm-12 control-label">
                                                <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Bed Number </th>
                                        <th> Floor </th>
                                        <th> Dependent Ward </th>
                                        <th> Unit </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($results as $index => $result)
                                    <tr class="odd gradeX">
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $result->bed_number }}</td>
                                        <td>{{ $result->floor->name ?? 'N/A' }}</td>
                                        <td>{{ $result->subWard->name ?? 'N/A' }}</td>
                                        <td>{{ $result->unit->unit_name ?? 'N/A' }}</td>
                                        <td>
                                            @if($result->activeAdmission)
                                                Admitted
                                            @else
                                                {{ $result->status == 1 ? 'Active' : 'Inactive' }}
                                            @endif
                                        </td>
                                        <td>{{ $result->created_at }}</td>
                                        <td>
                                            @if($result->activeAdmission)
                                                {{-- Bed is occupied - disable actions --}}
                                                <a href="#" onclick="return confirm('Bed is Occupied')" class="btn btn-primary btn-xs">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="#" class="btn btn-danger btn-xs" onclick="return confirm('Bed is Occupied')">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                            @else
                                                {{-- Bed is available - allow actions --}}
                                                <a href="{{ url('/ipd/bed-master/update/'.$result->id) }}" 
                                                onclick="return confirm('Want to update!')" 
                                                class="btn btn-primary btn-xs">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <a href="{{ url('/ipd/bed-master/delete/'.$result->id) }}" 
                                                class="btn btn-danger btn-xs" 
                                                onclick="return confirm('Want to delete!')">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    @endforelse
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection()