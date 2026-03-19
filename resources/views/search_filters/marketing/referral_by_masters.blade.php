<label class="col-lg-2 col-md-2 control-label">Referral Doctor</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control referral_by_master_id" name="referral_by_master_id">
        <option value="">All</option>
        <?php 
            $results = DB::table('referral_by_masters')->where('status',1)->get();
            foreach($results as $result){?>
        <option value="{{@$result->id}}" <?php if(@$post_data['referral_by_master_id']==@$result->id){echo 'selected';}?> >{{$result->name}}</option>
        <?php }?>
    </select>
</div>