<label class="col-lg-2 col-md-2 control-label">IPID</label>
<div class="col-lg-2 col-md-2">
    <select class="select_class searchWithDropDown" name="ipid">
        <option value="">&nbsp;</option>
        <?php 
            $ipids = DB::table('ipd_consultations')->where('status',3)->get();
            foreach($ipids as $ipid){?>
        <option value="{{@$ipid->ip_id}}" <?php if(@$post_data['ipid']==@$ipid->ip_id){echo 'selected';}?> >{{$ipid->ip_id}}</option>
        <?php }?>
    </select>
</div>