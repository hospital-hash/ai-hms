<label class="col-lg-2 col-md-2 control-label">Billing Head</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control billing_head_id" name="billing_head_id">
        <option value="">All</option>
        <?php 
            $billing_heads = DB::table('billing_heads')->where('status',1)->get();
            foreach($billing_heads as $billing_head){?>
        <option value="{{@$billing_head->id}}" <?php if(@$post_data['billing_head_id']==@$billing_head->id){echo 'selected';}?> >{{$billing_head->name}}</option>
        <?php }?>
    </select>
</div>