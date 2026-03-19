<label class="col-lg-2 col-md-2 control-label">Cheif Complain</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="chief_complain_id">
        <option value="">All</option>
        <?php 
            $chief_complains = DB::table('chief_complains')->where('status',1)->get();
            foreach($chief_complains as $chief_complain){?>
        <option value="{{@$chief_complain->id}}" <?php if(@$post_data['chief_complain_id']==@$chief_complain->id){echo 'selected';}?> >{{$chief_complain->name}}</option>
        <?php }?>
    </select>
</div>