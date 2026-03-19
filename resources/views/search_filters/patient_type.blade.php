<label class="col-lg-2 col-md-2 control-label">Patient Type</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="patient_type">
        <option value="">All</option>
        <option value="internal" <?php if(@$post_data['patient_type']=='internal'){echo 'selected';} ?> >Urban</option>
        <option value="external" <?php if(@$post_data['patient_type']=='external'){echo 'selected';} ?> >Rural</option>
    </select>
</div>