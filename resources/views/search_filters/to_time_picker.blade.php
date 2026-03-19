<div class="col-lg-1 col-md-1" style="width: 109px;">
    <div class="timepicker timepicker1" dir="ltr" style="margin-left: -24px;">
        <input type="text" value="<?php echo ($post_data['to_hours']==true) ? $post_data['to_hours'] : date('H');?>" class="hh N" min="0" max="23" placeholder="HH" maxlength="2" style="margin-left: -14px;" name="to_hours" />:
        <input type="text" class="mm N" min="0" max="59" placeholder="MM" maxlength="2" name="to_minutes" value="<?php echo ($post_data['to_minutes']==true) ? $post_data['to_minutes'] : date('i');?>" />
    </div>
</div>