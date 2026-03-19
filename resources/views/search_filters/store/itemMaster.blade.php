<label class="col-lg-2 col-md-2 control-label">Item</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" name="item_id">
        <option value="">All</option>
        <?php 
            $itemMasters = DB::table('store_item_masters')->where('status',1)->get();
            foreach($itemMasters as $itemMaster){?>
        <option value="{{@$itemMaster->id}}" <?php if(@$post_data['item_id']==@$itemMaster->id){echo 'selected';}?> >{{$itemMaster->item_name}}</option>
        <?php }?>
    </select>
</div>