<label class="col-lg-2 col-md-2 control-label">Module</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control" name="opd_ipd_module">
        <option value="">All</option>
        <option value="opd" <?php if($post_data['opd_ipd_module']=='opd'){ echo 'selected' ;}     ?>  >OPD</option>
        <option value="ipd" <?php if($post_data['opd_ipd_module']=='ipd'){ echo 'selected' ;}     ?> >IPD</option>
    </select>
</div>