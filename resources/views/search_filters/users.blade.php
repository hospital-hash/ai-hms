<label class="col-lg-2 col-md-2 control-label">	User</label>
<div class="col-lg-2 col-md-2">
    <select class="form-control searchWithDropDown" name="user_id">
        <option value="">All</option>
        <?php 
            $users = DB::table('users')->get();
            
            foreach($users as $user){?>
        <option value="{{@$user->id}}" <?php if(@$post_data['user_id']==@$user->id){echo 'selected';}?> >{{strtoupper($user->name)}}</option>
        <?php }?>
    </select>
</div>