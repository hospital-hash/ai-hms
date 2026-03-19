<label class="col-lg-2 col-md-2 control-label">Beds</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" name="bed_master_id">
        <option value="">All</option>
        <?php 
            $results = DB::table('bed_masters')->orderBy('bed_number')->whereIn('status',[0,1,2])->get();
            foreach($results as $result){?>
        <option value="{{@$result->id}}" <?php if(@$post_data['bed_master_id']==@$result->id){echo 'selected';}?> >{{$result->bed_number}}</option>
        <?php }?>
    </select>
</div>