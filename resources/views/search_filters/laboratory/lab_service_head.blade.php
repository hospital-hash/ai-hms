<label class="col-lg-2 col-md-2 control-label">Service Head</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control service_head_id" name="service_head_id">
        <option value="">All</option>
        <?php 
            $link_service = DB::table('link_modules')->where('name','Lab')->first();
            $service_heads = DB::table('service_heads')->where('link_services',$link_service->id)->get();
            foreach($service_heads as $service_head){?>
        <option value="{{@$service_head->id}}" <?php if(@$post_data['service_head_id']==@$service_head->id){echo 'selected';}?> >{{$service_head->name}}</option>
        <?php }?>
    </select>
</div>