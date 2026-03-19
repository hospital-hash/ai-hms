<label class="col-lg-2 col-md-2 control-label">	Ward</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="ward_id">
        <option value="">All</option>
        <?php 
            $sub_wards = DB::table('sub_wards')->where('status',1)->get();
            
            foreach($sub_wards as $sub_ward){?>
        <option value="{{@$sub_ward->id}}" <?php if(@$post_data['ward_id']==@$sub_ward->id){echo 'selected';}?> >{{$sub_ward->name}}</option>
        <?php }?>
    </select>
</div>