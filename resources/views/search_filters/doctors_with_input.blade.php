<label class="col-lg-2 col-md-2 control-label">	Doctor</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" id="doctor_id" name="doctor_id">
        <option value="">All</option>
        <?php 
            $doctors = DB::table('members')->where('status',1)->orderBy('first_name')->get();
            
            foreach($doctors as $doctor){?>
        <option value="{{@$doctor->member_code}}" <?php if(@$post_data['doctor_id']==@$doctor->member_code){echo 'selected';}?> >{{$doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name}}</option>
        <?php }?>
    </select>
</div>