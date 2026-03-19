<label class="col-lg-2 col-md-2 control-label">To Date</label>
<div class="col-lg-2 col-md-2">
    <input type="text" class="form-control mdl-textfield__input" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
</div>