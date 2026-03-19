<label class="col-lg-2 col-md-2 control-label">Item </label>
<div class="col-lg-2 col-md-2">
        <select name="item_id" class="select_class">
            <option value="">All</option>
            <?php $items = DB::table('ph_item_masters')->select('id','name')->where('status',1)->get();?>
            @foreach($items as $item)
            <option value="{{@$item->id}}" <?php if($post_data['item_id']==$item->name){ echo 'selected';}?> >{{@$item->name}}</option>
            @endforeach
        </select>
</div>