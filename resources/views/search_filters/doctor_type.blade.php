<label class="col-lg-2 col-md-2 control-label">Doctor Type</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="doctor_type">
        <option value="">All</option>
        <option value="internal" <?php if(@$post_data['doctor_type']=='internal'){echo 'selected';} ?> >Internal</option>
        <option value="external" <?php if(@$post_data['doctor_type']=='external'){echo 'selected';} ?> >External</option>
    </select>
</div>