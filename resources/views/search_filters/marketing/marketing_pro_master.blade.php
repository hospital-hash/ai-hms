<label class="col-lg-2 col-md-2 control-label">Marketing PRO</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control marketing_pro_master_id" name="marketing_pro_master_id">
        <option value="">All</option>
        <?php 
            $results = DB::table('marketing_pro_masters')->where('status',1)->get();
            foreach($results as $result){?>
        <option value="{{@$result->id}}" <?php if(@$post_data['marketing_pro_master_id']==@$result->id){echo 'selected';}?> >{{$result->name}}</option>
        <?php }?>
    </select>
</div>