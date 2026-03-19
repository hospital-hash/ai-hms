<label class="col-lg-2 col-md-2 control-label">Type Of Discharge</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="discharge_type_code">
        <option value="">All</option>
        <?php 
            $discharge_types = DB::table('mrd_discharge_types')->where('status',1)->get();
            foreach($discharge_types as $discharge_type){?>
        <option value="{{@$discharge_type->id}}" <?php if(@$post_data['discharge_type_code']==@$discharge_type->id){echo 'selected';}?> >{{$discharge_type->name}}</option>
        <?php }?>
    </select>
</div>