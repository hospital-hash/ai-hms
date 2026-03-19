<label class="col-lg-2 col-md-2 control-label">ICD Code</label>
<div class="col-lg-2 col-md-2">
    <select class="select_class searchWithDropDown" name="diagnostic_id">
        <option value="">&nbsp;</option>
        <?php 
            $diagnostices = DB::table('ipd_final_diagnostics')->where('status',1)->get();
            foreach($diagnostices as $diagnostice){?>
        <option value="{{@$diagnostice->id}}" <?php if(@$post_data['diagnostic_id']==@$diagnostice->id){echo 'selected';}?> >{{$diagnostice->code}}</option>
        <?php }?>
    </select>
</div>