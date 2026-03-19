@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-22">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" 
                            @if($timestamps!=null && $id!=null)
                            action="{{url('store/master/'.$id.'/update-company-master/'.$timestamps)}}" 
                            @else
                            action="{{url('store/master/store-store-company-master')}}"  
                            @endif
                            autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Name <span class="required_asterisk">*</span>
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" required class="form-control" name="name" value="<?php echo $row->name;?>">
                                        </div> 
                                        <label class="col-lg-2 col-md-2 control-label"> Contact 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="contact" value="<?php echo $row->contact;?>">
                                        </div> 
                                         <label class="col-lg-2 col-md-2 control-label">Address </label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" class="form-control" name="address" value="<?php echo $row->address;?>">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label"> Country 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select name="country_id" class="select_class select_country">
                                                <?php $countries = DB::table('countries')->get();?>
                                                <option value="">~~ Select Country ~~</option>
                                                <?php foreach($countries as $country){?>
                                                <option value="<?php echo $country->id;?>" <?php if($row->country_id==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                                <?php }?>
                                            </select>
                                        </div> 
                                        <label class="col-lg-2 col-md-2 control-label"> State 
                                        </label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="select_class select_state" name="state_id" id="state-dropdown" >
                                            <?php 
                                                $state_qry = DB::table('states')->where('id',$row->state_id)->first();
                                                if($state_qry){
                                            ?>
                                                <option value="<?php echo $state_qry->id;?>"><?php echo $state_qry->name;?></option>
                                                <?php }else{?>
                                                <option value="">~~ Select State ~~</option>
                                                <?php }?>
                                            </select>
                                        </div> 
                                         <label class="col-lg-2 col-md-2 control-label">City </label>
                                        <div class="col-lg-2 col-md-2">
                                        <select class="select_class select_city" name="city_id" id="city-dropdown" >
                                            <?php 
                                            $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                            if($city_qry){
                                            ?>
                                            <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                            <?php }else{?>
                                            <option value="">~~ Select City ~~</option>
                                            <?php }?>
                                        </select>
                                        </div> 
                                        
                                </div>
                                 <div class="form-group row">
                                         <div class="col-lg-2 col-md-2 offset-sm-10" align="right">
                                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                                            <button type="submit" class="btn btn-info m-r-20">Reset</button>
                                        </div> 
                                </div>
                                
                                </div>
                            </form>
                        </div>
                         
                                    <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"  id="example4">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr.No</th>
                                        <th nowrap> Name     </th>
                                        <th nowrap> Contact </th>
                                        <th nowrap> Address </th>
                                        <th nowrap> Status    </th>
                                        <th nowrap> Action    </th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                    ?>
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$result->name}}</td>
                                        <td>{{$result->contact}}</td>
                                        <td>{{$result->address}}</td>
                                        <td>
                                            <a href="{{url('store/master/'.$result->id.'/company-master-status/'.$result->timestamp)}}">
                                                @if($result->status==1)
                                                <span class="label label-sm label-success ">Active</span>
                                                @else
                                                <span class="label label-sm label-danger">Inactive</span>
                                                @endif
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{url('store/master/'.$result->id.'/update-company-master',$result->timestamp)}}" onclick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('store/master/'.$result->id.'/delete-company-master',$result->timestamp)}}" class="btn btn-danger btn-xs" onclick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                            
                                        </td>
                                    </tr>
                                    <?php } }?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>

@endsection()
