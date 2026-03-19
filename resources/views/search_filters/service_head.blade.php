<label class="col-lg-2 col-md-2 control-label">Service Head</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control service_head_id searchWithDropDown" name="service_head_id">
        <option value="">All</option>
        <?php 
            if(@$post_data['billing_head_id'] != null)
            {
                $service_heads = DB::table('service_heads')->where(['status'=>1,'billing_head_id'=>@$post_data['billing_head_id']])->get();
            }
            else
            {
                $service_heads = DB::table('service_heads')->where('status',1)->get();
            }
            foreach($service_heads as $service_head){?>
        <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
        <?php }?>
    </select>
</div>