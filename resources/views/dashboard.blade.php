@extends('layouts/app')

@section('body_container')

<div class="page-container">
	<!-- start page content -->
	@include('return_response_msessage')
	<div class="page-content-wrapper">
		<div class="page-content">
			<?php if(Session::get('error')){?>
			<div class="alert alert-danger"><?php echo Session::get('error');?></div>
			<?php } if(Session::get('success')){?>
			<div class="alert alert-success"><?php echo Session::get('success');?></div>
			<?php }?>
			<div class="state-overview">
				<div class="row">
					<?php 
					$user_id = Auth()->User()->id;
					$roles = DB::table('roles')->where('status','=',1)->get();
						foreach($roles as $role){
							$role_management = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_id'=>$role->id])->first();
							if($role_management){
					?>
					<div class="col-xl-3 col-md-6 col-12">
						<form action="{{url('manage-role')}}" method="post">
						@csrf
							<input type="hidden" value='{{$role->id}}' name="role_id">
							<button type="submit" class="dashboard_text">
							<div class="info-box bg-blue">
								<span class="info-box-icon push-bottom"><img src="{{url('assets/img/admin/'.$role->role_image)}}" class="dashboard_images"></span>
								<div class="info-box-content">
									<span class="info-box-text">&nbsp;</span>
									<span class="info-box-number">{{$role->name}}</span>
									<div class="progress">
										<div class="progress-bar" style="width: 100%"></div>
									</div>
									<span class="progress-description">
									All Link Module Include Here
									</span>
								</div>
							</div>
							</button>
						</form>
					</div>
					<?php } if(empty($role_management)){ ?>
					<!-- <div class="col-xl-3 col-md-6 col-12">
							<input type="hidden" value='{{$role->id}}' name="role_id">
							<button type="submit" class="dashboard_text" disabled="disabled">
							<div class="info-box bg-blue">
								<span class="info-box-icon push-bottom"><img src="{{url('assets/img/admin/'.$role->role_image)}}" class="dashboard_images"></span>
								<div class="info-box-content">
									<span class="info-box-text">&nbsp;</span>
									<span class="info-box-number">{{$role->name}}</span>
									<div class="progress">
										<div class="progress-bar" style="width: 100%"></div>
									</div>
									<span class="progress-description">
									All Link Module Include Here
									</span>
								</div>
							</div>
							</button>
						</form> -->
					<!-- </div> -->
					<?php } }?>
				</div>
			</div>
		</div>
	</div>
	<!-- end page content -->
	
</div>

@endsection()