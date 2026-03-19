<label class="col-lg-2 col-md-2 control-label">Unit</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="unit_id">
        <option value="">All</option>
        <?php 
            $units = DB::table('doctor_units')->where('status',1)->get();
            foreach($units as $unit){?>
        <option value="{{@$unit->id}}" <?php if(@$post_data['unit_id']==@$unit->id){echo 'selected';}?> >{{$unit->unit_name}}</option>
        <?php }?>
    </select>
</div>