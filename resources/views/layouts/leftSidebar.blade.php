<div class="sidebar-container">
    <div class="sidemenu-container navbar-collapse collapse fixed-menu">
        <div id="remove-scroll" class="left-sidemenu">
            <ul class="sidemenu  page-header-fixed slimscroll-style" data-keep-expanded="false"
                data-auto-scroll="true" data-slide-speed="200" style="padding-top: 20px" style="background: rgb(253, 126, 20);">
                <li class="sidebar-toggler-wrapper hide" style="background: rgb(253, 126, 20);">
                    <div class="sidebar-toggler">
                        <span></span>
                    </div>
                </li>
                <li class="sidebar-user-panel">
                    <div class="user-panel">
                        <div class="pull-left image">
                            <img src="{{url(website_setting()->assets)}}/assets/img/building.jpg" class="img-circle user-img-circle" style="height:70px;" alt="User Image" />
                        </div>
                        <div class="pull-left info">
                            <p> {{strtoupper(Auth()->User()->name)}}</p>
                            <a href="#"><i class="fa fa-circle user-online"></i><span class="txtOnline">
                                    Online</span></a>
                        </div>
                    </div>
                </li>
                <li class="nav-item start">
                    <a href="{{url('dashboard')}}" class="nav-link nav-toggle">
                        <i class="material-icons">dashboard</i>
                        <span class="title">Dashboard</span>
                       
                    </a>
                </li>
                <?php 
                    ##########	get role session & user id session
                    $user_id = Auth()->User()->id;
                    $session_role_id = Session::get('session_role_id');
                    ##########	get role module as per role session
                    $role_modules =  DB::table('role_modules')->where('role_id', '=', $session_role_id)->where('parent_id','=',NULL)->where('status',1)->get();
                    if(count($role_modules)>0){
                    ##########	loop for get role module row
                    foreach($role_modules as $role_module){
                        ##########	query for check user role permission
                        $user_role_permission_level_one = DB::table('user_role_permissions')->select('id')->where(['member_id'=>$user_id,'role_module_id'=>$role_module->id])->first();
                        if($user_role_permission_level_one==true){
                        $sub_menus =  DB::table('role_modules')->where('parent_id', '=', $role_module->id)->where('status',1)->get();
                ?>
                <li class="nav-item">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="material-icons">dashboard</i>
                        <span class="title"><?php echo $role_module->name;?></span>
                        <span class="arrow"></span>
                    </a>
                    <ul class="sub-menu">
                        <?php 
                            foreach($sub_menus as $sub_menu){
                            $user_role_permission_level_two = DB::table('user_role_permissions')->select('id')->where(['member_id'=>$user_id,'role_module_id'=>$sub_menu->id])->first();
                            if($user_role_permission_level_two==true){
                            $child_menus = DB::table('role_modules')->where('parent_id', '=', $sub_menu->id)->where('status',1)->get();
                        ?>
                        <li class="nav-item">
                        <?php if($sub_menu->route_url=='#')
                                {
                                if(count($child_menus)>0){?>
                            <a href="javascript:;"  class="nav-link nav-toggle">
                                <i class="fa fa-university"></i> <?php echo $sub_menu->name;?>
                                <?php if(count($child_menus)>0){ ?><span class="arrow"></span><?php }?>
                            </a>
                        <?php }else{?>
                            <!--<a href="javascript:;" style="opacity: 0.5;" class="nav-link nav-toggle">-->
                            <!--    <i class="fa fa-university"></i> <?php echo $sub_menu->name;?>-->
                            <!--    <?php if(count($child_menus)>0){ ?><span class="arrow"></span><?php }?>-->
                            <!--</a>-->
                            <?php } }else{ ?>
                            <form action="{{url('manage-link-module')}}" method="post">
                            @csrf
                                <input type="hidden" value='{{$sub_menu->id}}' name="role_module_id">
                                <input type="hidden" value='{{$sub_menu->route_url}}' name="role_module_route_link">
                                <input type="hidden" value='{{$sub_menu->name}}' name="role_module_name">
                                <button type="submit" style="background-color: #f4f6f9 ; border: none; padding: 8px 15px 8px 43px;">
                                    <i class="fa fa-university"></i>
                                    <?php echo substr($sub_menu->name,0,20);?>
                                </button>
                            </form>
                            <?php }?>
                            <ul class="sub-menu">
                                <li class="nav-item">
                            <?php foreach($child_menus as $child_menu){
                                $user_role_permission_level_three = DB::table('user_role_permissions')->select('id')->where(['member_id'=>$user_id,'role_module_id'=>$child_menu->id])->first();

                                $sub_child_menus = DB::table('role_modules')->where('parent_id', '=', $child_menu->id)->where('status',1)->get();

                                if($user_role_permission_level_three==true){
                                if($child_menu->route_url=='#')	{
                                    if(count($sub_child_menus)>0){?>
                                        <a href="javascript:;"  class="nav-link nav-toggle">
                                            <i class="fa fa-university"></i> <?php echo $child_menu->name;?>
                                            <?php if(count($sub_child_menus)>0){ ?><span class="arrow"></span><?php }?>
                                        </a>
                                        <ul class="sub-menu">
                                            <?php 
                                                foreach($sub_child_menus as $sub_child_menu){
                                                $user_role_permission_level_four = DB::table('user_role_permissions')->select('id')->where(['member_id'=>$user_id,'role_module_id'=>$sub_child_menu->id])->first();
                                                $sub_sub_child_menus = DB::table('role_modules')->where('parent_id', '=', $sub_child_menu->id)->where('status',1)->get();
                                                if($user_role_permission_level_four==true){
                                            ?>
                                            <li class="nav-item">
                                            <?php if($sub_child_menu->route_url=='#')
                                                {
                                                if(count($sub_sub_child_menus)>0){?>
                                            <!--<a href="javascript:;"  class="nav-link nav-toggle">-->
                                            <!--    <i class="fa fa-university"></i> <?php echo $sub_child_menu->name;?>-->
                                            <!--    <?php if(count($sub_sub_child_menus)>0){ ?><span class="arrow"></span><?php }?>-->
                                            <!--</a>-->
                                        <?php }else{?>
                                            <!-- <a href="javascript:;" style="opacity: 0.5;" class="nav-link nav-toggle">
                                               <i class="fa fa-university"></i> <?php echo $sub_child_menu->name;?>
                                               <?php if(count($sub_sub_child_menus)>0){ ?><span class="arrow"></span><?php }?>
                                            </a> -->
                                            <?php } }else{ ?>
                                            <form action="{{url('manage-link-module')}}" method="post">
                                            @csrf
                                                <input type="hidden" value='{{$sub_child_menu->id}}' name="role_module_id">
                                                <input type="hidden" value='{{$sub_child_menu->route_url}}' name="role_module_route_link">
                                                <input type="hidden" value='{{$sub_child_menu->name}}' name="role_module_name">
                                                <button type="submit" style="background-color: #f4f6f9 ; border: none; padding: 8px 15px 8px 43px;">
                                                    <i class="fa fa-university"></i>
                                                    <?php echo substr($sub_child_menu->name,0,20);?>
                                                </button>
                                            </form>
                                            <?php }?>    
                                            </li>
                                            <?php } }?>
                                        </ul>
                                    <?php }else{?>
                                
                                   <!--<a href="javascript:;" class="nav-link nav-toggle" style="padding-left: 42px">-->
                                   <!--    <i class="fa fa-bell-o"></i> <?php echo $child_menu->name;?>-->
                                   <!--     <span class="arrow "></span>-->
                                   <!--</a>-->
                                </li>
                                <?php } } else{ ?>
                                <li class="nav-item">
                                
                                <form action="{{url('manage-link-module')}}" method="post" style="border-bottom:1px solid #fff;">
                                @csrf
                                    <input type="hidden" value='{{$child_menu->id}}' name="role_module_id">
                                    <input type="hidden" value='{{$child_menu->route_url}}' name="role_module_route_link">
                                    <input type="hidden" value='{{$child_menu->name}}' name="role_module_name">
                                    <button type="submit" style="background-color: #f4f6f9 ; border: none; padding-left: 60px; padding: 8px 15px 8px 43px;" ><i class="fa fa-bell-o"></i><?php echo $child_menu->name;?></button>
                                </form>
                                </li>
                                <?php } } }?>
                            </ul>
                        </li>
                        <?php } } ?>
                    </ul>
                </li>
                <?php } } }?>
            </ul>
        </div>
    </div>
</div>