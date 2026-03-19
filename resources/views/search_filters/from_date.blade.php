<label class="col-lg-2 col-md-2 control-label">From Date </label>
<div class="col-lg-2 col-md-2">
    <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
    <!-- <input type="time" class="form-control" name="form_time" id="form_time" step="3600000"> -->
</div>