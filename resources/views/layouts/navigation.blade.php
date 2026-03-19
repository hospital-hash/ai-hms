<div class="navbar-custom">
	<div class="hor-menu hidden-sm hidden-xs">
		<ul class="nav navbar-nav">
			<li class="mega-menu-dropdown active open">
				<a href="{{url('dashboard')}}" class="dropdown-toggle"> <i class="material-icons" style="color:white;"></i> Dashboard:: </a>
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
					$user_role_permission_level_one = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_module_id'=>$role_module->id])->first();
					if($user_role_permission_level_one==true){
					$sub_menus =  DB::table('role_modules')->where('parent_id', '=', $role_module->id)->where('status',1)->get();
			?>
			<li class="classic-menu-dropdown mega-menu-dropdown">
        		<a href="#" class=" megamenu-dropdown" data-close-others="true"> <?php echo $role_module->name;?>
        			<i class="fa fa-angle-down"></i>
        			<span class="arrow "></span>
        		</a>
        		<ul class="dropdown-menu pull-left">
					<?php 
						foreach($sub_menus as $sub_menu){
						$user_role_permission_level_two = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_module_id'=>$sub_menu->id])->first();
						if($user_role_permission_level_two==true){
						$child_menus = DB::table('role_modules')->where('parent_id', '=', $sub_menu->id)->where('status',1)->get();
					?>
        			<li class="<?php if(count($child_menus)>0){ echo 'dropdown-submenu';}else{ echo 'nav-item';}?>">
						<?php if($sub_menu->route_url=='#'){
							if(count($child_menus)>0){?>
						<a href='{{url("$sub_menu->route_url")}}'><?php echo $sub_menu->name;?></a>
						<?php }else{?>
						<!-- <a href='javascript:vsoid(0)' style="opacity: 0.5;"><?php //echo $sub_menu->name;?></a> -->
						<?php } }else{ ?>
						<form action="{{url('manage-link-module')}}" method="post" style="border-bottom:1px solid #fff">
							@csrf
							<input type="hidden" value='{{$sub_menu->id}}' name="role_module_id">
							<input type="hidden" value='{{$sub_menu->route_url}}' name="role_module_route_link">
							<input type="hidden" value='{{$sub_menu->name}}' name="role_module_name">
							<button type="submit" style="background-color: #007d9e ;color: #ffff; border: none;    font-family: Poppins, sans-serif; font-size: 14px;  font-weight: 300; padding: 5px 10px;  white-space: normal;"><?php echo $sub_menu->name;?></button>
						</form>
						<?php }?>
        				<ul class="dropdown-menu">
							<?php foreach($child_menus as $child_menu){
								$user_role_permission_level_three = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_module_id'=>$child_menu->id])->first();
								$sub_child_menus = DB::table('role_modules')->where('parent_id', '=', $child_menu->id)->where('status',1)->get();
								if($user_role_permission_level_three==true){
								if($child_menu->route_url=='#')	{?>
							<li class="<?php if(count($sub_child_menus)>0){ echo 'dropdown-submenu';}else{ echo 'nav-item';}?>">
								<?php if($child_menu->route_url=='#'){
									if(count($sub_child_menus)>0){?>
									<a href='{{url("$child_menu->route_url")}}'><?php echo $child_menu->name;?></a>
									<?php }else{?>
									<!-- <a href='javascript:vsoid(0)' style="opacity: 0.5;"><?php //echo $child_menu->name;?></a> -->
									<?php } }else{ ?>
									<form action="{{url('manage-link-module')}}" method="post" style="border-bottom:1px solid #fff">
										@csrf
										<input type="hidden" value='{{$child_menu->id}}' name="role_module_id">
										<input type="hidden" value='{{$child_menu->route_url}}' name="role_module_route_link">
										<input type="hidden" value='{{$child_menu->name}}' name="role_module_name">
										<button type="submit" style="background-color: #007d9e ;color: #ffff; border: none;    font-family: Poppins, sans-serif; font-size: 14px;  font-weight: 300; padding: 5px 10px;  white-space: normal;"><?php echo $sub_menu->name;?></button>
									</form>
									<?php }?>
									<ul class="dropdown-menu">
										<?php 
											foreach($sub_child_menus as $sub_child_menu){
											$user_role_permission_level_four = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_module_id'=>$sub_child_menu->id])->first();
											$sub_sub_child_menus = DB::table('role_modules')->where('parent_id', '=', $sub_child_menu->id)->where('status',1)->get();
											if($user_role_permission_level_four==true){
										?>
										<li>
										<?php if($sub_child_menu->route_url=='#'){
											if(count($sub_sub_child_menus)>0){?>
											<a href='{{url("$sub_child_menu->route_url")}}'><?php echo $child_menu->name;?></a>
											<?php }else{?>
											<a href='javascript:vsoid(0)' style="opacity: 0.5;"><?php echo $sub_child_menu->name;?></a>
											<?php } }else{ ?>
											<form action="{{url('manage-link-module')}}" method="post" style="border-bottom:1px solid #fff">
												@csrf
												<input type="hidden" value='{{$sub_child_menu->id}}' name="role_module_id">
												<input type="hidden" value='{{$sub_child_menu->route_url}}' name="role_module_route_link">
												<input type="hidden" value='{{$sub_child_menu->name}}' name="role_module_name">
												<button type="submit" style="background-color: #007d9e ;color: #ffff; border: none;    font-family: Poppins, sans-serif; font-size: 14px;  font-weight: 300; padding: 5px 10px;  white-space: normal;"><?php echo $sub_child_menu->name;?></button>
											</form>
											<?php }?>
										</li>
										<?php } }?>
									</ul>
							</li>
							<?php } else{ ?>
								
        					<li class="nav-item">
							<form action="{{url('manage-link-module')}}" method="post" style="border-bottom:1px solid #fff">
							@csrf
								<input type="hidden" value='{{$child_menu->id}}' name="role_module_id">
								<input type="hidden" value='{{$child_menu->route_url}}' name="role_module_route_link">
								<input type="hidden" value='{{$child_menu->name}}' name="role_module_name">
								<button type="submit" style="background-color: #007d9e ;color: #ffff; border: none;    font-family: Poppins, sans-serif; font-size: 14px;  font-weight: 300; padding: 5px 10px;  white-space: normal;"><?php echo $child_menu->name;?></button>
							</form>
        						<!-- <a href='{{url("$child_menu->route_url")}}' class="nav-link"> <span class="title"><?php echo $child_menu->name;?></span>
        						</a> -->
								<!-- <ul class="dropdown-menu">
									<li class="nav-item" style="opacity: 0.5;">
										<a href='{{url("$child_menu->route_url")}}' class="nav-link"> <span class="title">This fourth child</span>
										</a>
									</li>
								</ul> -->
        					</li>
							<?php } } }?>
        				</ul>
        			</li>
					<?php } } ?>
        		</ul>
        	</li>
			<?php } } }?>
			<li class="mega-menu-dropdown active open" style="float: right;">
				<a href="{{url('dashboard')}}" class="dropdown-toggle"> <i class="material-icons" style="color:white;"></i> {{Session::get('role_module_name')}} </a>
			</li>
			<li class="mega-menu-dropdown active open" style="float: right;">
				<a href="{{url('dashboard')}}" class="dropdown-toggle"> <i class="material-icons" style="color:white;"></i> {{Session::get('session_role_name')}}:: </a>
			</li>
		</ul>
	</div>
</div>