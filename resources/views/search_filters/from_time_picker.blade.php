<div class="col-lg-1 col-md-1" style="width: 109px;">
    <div class="timepicker timepicker1" dir="ltr" style="margin-left: -24px;">
        <input type="text" class="hh N" min="0" max="23" placeholder="HH" value="<?php echo ($post_data['from_hours']==true) ? $post_data['from_hours'] : '00';?>" maxlength="2" style="margin-left: -14px;" name="from_hours" />:
        <input type="text" class="mm N" min="0" max="59" placeholder="MM" value="<?php echo ($post_data['from_minutes']==true) ? $post_data['from_minutes'] : '00';?>" maxlength="2" name="from_minutes" />
    </div>
</div>