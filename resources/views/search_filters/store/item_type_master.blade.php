<label class="col-lg-2 col-md-2 control-label">Item Type</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" name="item_type_id">
        <option value="">All</option>
        <?php 
            $item_types = DB::table('store_item_type_masters')->where('status',1)->get();
            foreach($item_types as $item_type){?>
        <option value="{{@$item_type->code}}" <?php if(@$post_data['item_type_id']==@$item_type->code){echo 'selected';}?> >{{$item_type->name}}</option>
        <?php }?>
    </select>
</div>