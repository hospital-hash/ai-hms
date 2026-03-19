<label class="col-lg-2 col-md-2 control-label">Gender</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="gender_id">
        <option value="">All</option>
        <?php 
            $genders = DB::table('genders')->where('status',1)->get();
            foreach($genders as $gender){?>
        <option value="{{@$gender->id}}" <?php if(@$post_data['gender_id']==@$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
        <?php }?>
    </select>
</div>