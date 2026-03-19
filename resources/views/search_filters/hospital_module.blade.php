<label class="col-lg-2 col-md-2 control-label">	Module 
</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="module_type">
        <option value="">All</option>
        <option value="UHID" <?php if(@$post_data['module_type']=='UHID'){echo 'selected';}?> >UHID</option>
        <option value="OPD" <?php if(@$post_data['module_type']=='OPD'){echo 'selected';}?> >OPD</option>
        <option value="IPD" <?php if(@$post_data['module_type']=='IPD'){echo 'selected';}?> >IPD</option>
    </select>
</div>