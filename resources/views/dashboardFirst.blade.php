@extends('layouts/app')

@section('body_container')
<div class="page-container">
	<!-- start page content -->
	<div class="page-content-wrapper">
		<div class="page-content">
			<?php if(Session::get('error')){?>
			<div class="alert alert-danger"><?php echo Session::get('error');?></div>
			<?php } if(Session::get('success')){?>
			<div class="alert alert-success"><?php echo Session::get('success');?></div>
			<?php }?>
			<div class="state-overview">
				<div class="row">
				    <div class="col-xl-1 col-md-1 col-1">
					</div>
					<div class="col-xl-10 col-md-10 col-10">
					    <table class="table" style="overflow-x:auto;">
                          <tbody>
                            <tr>
							 <?php 
							 	$user_id = Auth()->User()->id;
							 	$roles = DB::table('roles')->where('status','=',1)->limit(8)->get();
								 foreach($roles as $role){
									 $role_management = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_id'=>$role->id])->first();
									 if($role_management){
							 ?>
                              <td>
								<form action="{{url('manage-role')}}" method="post">
									@csrf
									<input type="hidden" value='{{$role->id}}' name="role_id">
									<button type="submit" class="dashboard_text">
									<div class="info-box bg-darkblue">
										<img src="{{url('assets/img/admin/'.$role->role_image)}}" class="dashboard_images">
										<div type="submit" class="dashboard_text">{{$role->name}}</div>
									</div>
									</button>
								</form>
                              </td>
							  <?php } if(empty($role_management)){ ?>
							  <td>
								<input type="hidden" value='{{$role->id}}' name="role_id">
								<button type="submit" class="dashboard_text" disabled="disabled">
								<div class="info-box bg-darkblue">
									<img src="{{url('assets/img/admin/'.$role->role_image)}}" class="dashboard_images">
									<div type="submit" class="dashboard_text">{{$role->name}}</div>
								</div>
								</button>
						      </td>
							<?php } }?>
                            </tr>
                            <tr>
								<?php 
									$roles1 = DB::table('roles')->whereIn('id',[9,10,11,12,13,14,15,16])->where('status','=',1)->limit(8)->get();
									foreach($roles1 as $role1){
										$role_management = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_id'=>$role1->id])->first();
									 	if($role_management){
								?>
								<td>
									<form action="{{url('manage-role')}}" method="post">
										@csrf
										<input type="hidden" value='{{$role1->id}}' name="role_id">
										<button type="submit" class="dashboard_text">
										<div class="info-box bg-darkblue">
											<img src="{{url('assets/img/admin/'.$role1->role_image)}}" class="dashboard_images">
											<div type="submit" class="dashboard_text">{{$role1->name}}</div>
										</div>
										</button>
									</form>
								</td>
								<?php } if(empty($role_management)){ ?>
								<td>
									<input type="hidden" value='{{$role1->id}}' name="role_id">
									<button type="submit" class="dashboard_text" disabled="disabled">
									<div class="info-box bg-darkblue">
										<img src="{{url('assets/img/admin/'.$role1->role_image)}}" class="dashboard_images">
										<div type="submit" class="dashboard_text">{{$role1->name}}</div>
									</div>
									</button>
								</td>
								<?php }  } ?>
                            </tr>
								
                            <tr>
								<?php 
									$roles2 = DB::table('roles')->whereIn('id',[17,18,19,20,21,22,23,24])->where('status','=',1)->limit(8)->get();
									foreach($roles2 as $role2){
										$role_management = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_id'=>$role2->id])->first();
									 	if($role_management){
								?>
								<td>
									<form action="{{url('manage-role')}}" method="post">
										@csrf
										<input type="hidden" value='{{$role2->id}}' name="role_id">
										<button type="submit" class="dashboard_text">
										<div class="info-box bg-darkblue">
											<img src="{{url('assets/img/admin/'.$role2->role_image)}}" class="dashboard_images">
											<div type="submit" class="dashboard_text">{{$role2->name}}</div>
										</div>
										</button>
									</form>
								</td>
								<?php }if(empty($role_management)){	?>
								<td>
									<input type="hidden" value='{{$role2->id}}' name="role_id">
									<button type="submit" class="dashboard_text" disabled="disabled">
									<div class="info-box bg-darkblue">
										<img src="{{url('assets/img/admin/'.$role2->role_image)}}" class="dashboard_images">
										<div type="submit" class="dashboard_text">{{$role2->name}}</div>
									</div>
									</button>
								</td>
								<?php } } ?>
                            </tr>
                          </tbody>
                        </table>
					</div>
				    <div class="col-xl-1 col-md-1 col-1">
					</div>
				    <div class="col-xl-2 col-md-6 col-12">
					</div>
				</div>
			</div>
			<!-- end widget -->
		</div>
	</div>
	<!-- end page content -->
	
</div>

@endsection()