<label class="col-lg-2 col-md-2 control-label">Department</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="department_id">
        <option value="">All</option>
        <?php 
            $departments = DB::table('hospital_sub_departments')->where('status',1)->get();
            foreach($departments as $department){
        ?>
        <option value="{{@$department->id}}" <?php if(@$post_data['department_id']==@$department->id){echo 'selected';}?> >{{$department->name}}</option>
        <?php }?>
    </select>
</div>