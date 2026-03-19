<label class="col-lg-2 col-md-2 control-label">Department </label>
<div class="col-lg-2 col-md-2">
        <select name="intra_store_id" class="select_class">
            <option value="">All</option>
            <?php $intra_stores = DB::table('ph_intra_stores')->select('id','name')->where('status',null)->get();?>
            @foreach($intra_stores as $intra_store)
            <option value="{{@$intra_store->id}}"  >{{@$intra_store->name}}</option>
            @endforeach
        </select>
</div>