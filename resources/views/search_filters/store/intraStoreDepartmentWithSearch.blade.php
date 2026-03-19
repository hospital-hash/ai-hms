<label class="col-lg-2 col-md-2 control-label">Department</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" name="intra_store_department_id">
        <option value="">All</option>
        <?php 
            $departments = DB::table('ph_intra_stores')->get();
            foreach($departments as $department){?>
        <option value="{{@$department->id}}" <?php if(@$post_data['intra_store_department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
        <?php }?>
    </select>
</div>