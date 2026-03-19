<label class="col-lg-2 col-md-2 control-label">Service</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control service_master_id" name="service_master_id">
        <option value="">All</option>
        <?php 
            if(@$post_data['service_head_id'] != null)
            {
                $service_masters = DB::table('service_masters')->where(['status'=>1,'service_head_id'=>@$post_data['service_head_id']])->get();
            }
            else
            {
                $service_masters = DB::table('service_masters')->where('status',1)->get();
            }
            
            foreach($service_masters as $service_masters){?>
        <option value="{{@$service_masters->sm_code}}" <?php if(@$post_data['service_master_id']==@$service_masters->sm_code){echo 'selected';}?> >{{$service_masters->service_name}}</option>
        <?php }?>
    </select>
</div>