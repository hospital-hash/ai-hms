<label class="col-lg-2 col-md-2 control-label">Consultation Type</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="consultation_type_id">
        <option value="">All</option>
        <?php 
            $consult_types = DB::table('consultation_types')->where('status',1)->get();
            foreach($consult_types as $consult_type){?>
        <option value="{{@$consult_type->id}}" <?php if(@$post_data['consultation_type_id']==@$consult_type->id){echo 'selected';}?> >{{$consult_type->name}}</option>
        <?php }?>
    </select>
</div>