<label class="col-lg-2 col-md-2 control-label" for="tax_name">Tax Type</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="tax_name">
        <option value="">All</option>
        <?php 
            $taxes = DB::table('store_tax_masters')->where('status',1)->get();
            foreach($taxes as $tax){?>
        <option value="{{@$tax->name}}" <?php if(@$post_data['tax_name']==@$tax->id){echo 'selected';}?> >GST @ {{$tax->name}}%</option>
        <?php }?>
    </select>
</div>