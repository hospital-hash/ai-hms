<label class="col-lg-2 col-md-2 control-label">Status</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control status" name="status">
        <option value="" selected>All</option>
        <option value="1" <?php if(@$post_data['status']==1){echo 'selected';}?> >Active</option>
        <option value="0" <?php if(@$post_data['status']==0){echo 'selected';}?> >In Active</option>
    </select>
</div>