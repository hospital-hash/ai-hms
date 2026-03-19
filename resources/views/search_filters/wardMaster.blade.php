<label class="col-lg-2 col-md-2 control-label">	Ward</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="ward_id">
        <option value="">All</option>
        <?php 
            $wards = DB::table('ward_masters')->where('status',1)->get();
            
            foreach($wards as $ward){?>
        <option value="{{@$ward->id}}" <?php if(@$post_data['ward_id']==@$ward->id){echo 'selected';}?> >{{$ward->name}}</option>
        <?php }?>
    </select>
</div>