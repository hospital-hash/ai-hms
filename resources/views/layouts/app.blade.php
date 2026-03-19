<!DOCTYPE html>
<html lang="en">
<!-- BEGIN HEAD -->

<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1" name="viewport" />
	<title>{{website_setting()->title}}</title>
	<!-- google font -->
	<!--<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet" type="text/css" />-->
	<!-- icons -->
	<script src="{{url('')}}/assets/ckeditor/ckeditor.js"></script>
	<script src="{{url('')}}/assets/ckeditor/samples/js/sample.js"></script>
	<link href="{{url('')}}/assets/bundles/simple-line-icons/simple-line-icons.min.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
	<!--<link href="{{url('')}}/assets/bundles/bootstrap-editable/bootstrap-editable/css/bootstrap-editable.css" rel="stylesheet" type="text/css" />-->
	<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
	<!--bootstrap -->
	<link href="{{url('')}}/assets/bundles/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<!-- search with dropdown css -->
	<link href="{{url('')}}/assets/js/jqueryDropdownSearch/jquery.searchableSelect.css" rel="stylesheet" type="text/css">
	<!-- Material Design Lite CSS -->
	<!--<link rel="stylesheet" href="{{url('')}}/assets/bundles/material/material.min.css">-->
	<!--<link rel="stylesheet" href="{{url('')}}/assets/css/material_style.css">-->
	<!-- Theme Styles -->
	<link href="{{url('')}}/assets/css/theme_style.css" rel="stylesheet" id="rt_style_components" type="text/css" />
	<!--<link href="{{url('')}}/assets/css/plugins.min.css" rel="stylesheet" type="text/css" />-->
	<link href="{{url('')}}/assets/css/style.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/responsive.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/theme-color.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="{{url('')}}/assets/bundles/flatpicker/css/flatpickr.min.css" />
	<link href="{{url('')}}/assets/css/custom_style.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/custom_css/timePicker.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/bundles/summernote/summernote.css" rel="stylesheet">
	<!-- Bootstrap WYSIWYG's JavaScript -->
	<!--<link href="{{url('')}}/assets/css/text_editor/wysiwyg.css" rel="stylesheet" />-->
	
	<meta name="csrf-token" content="{{ csrf_token() }}" />
	<!-- favicon -->
	<link rel="shortcut icon" href="{{url('')}}/assets/img/favicon.ico" />
</head>
<style>
/* Bell icon highlight - Blinking on/off like a bulb */
.bell-highlight {
    position: relative;
}

.bell-highlight .fa-bell-o {
    animation: bell-blink 1.5s ease-in-out infinite;
    color: #ffc107; /* Yellow color like a bulb */
}

/* Blinking animation - on and off */
@keyframes bell-blink {
    0%, 100% {
        opacity: 1;
        color: #ffc107;
        text-shadow: 0 0 10px rgba(255, 193, 7, 0.8),
                     0 0 20px rgba(255, 193, 7, 0.6);
    }
    50% {
        opacity: 0.3;
        color: #ffdb4d;
        text-shadow: 0 0 5px rgba(255, 193, 7, 0.3);
    }
}

/* Optional: Add a glow effect around the bell */
.bell-highlight::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 193, 7, 0.2);
    animation: bell-glow 1.5s ease-in-out infinite;
    z-index: -1;
}

@keyframes bell-glow {
    0%, 100% {
        transform: translate(-50%, -50%) scale(1);
        opacity: 0.5;
    }
    50% {
        transform: translate(-50%, -50%) scale(1.2);
        opacity: 0;
    }
}

/* Badge styling */
.bell-highlight .badge {
    animation: badge-pulse 1.5s ease-in-out infinite;
}

@keyframes badge-pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.1);
    }
}
</style>
<!-- END HEAD -->
<?php error_reporting(0);?>
<body
	class="page-header-fixed sidemenu-closed-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">
	<div class="page-wrapper">
		<!-- start header -->
		<div class="page-header navbar navbar-fixed-top">
			<div class="page-header-inner">
				<!-- logo start -->
				<div class="page-logo">
					<a href="{{url('dashboard')}}">
					    <img src="{{url(website_setting()->assets.'/assets/img/United_medicity.png')}}" id="mlogo" alt="medcorp limited" style="height: 40px; width: auto; margin: -13px;">
						<!--<span class="logo-icon fa fa-stethoscope fa-rotate-45"></span>-->
						<!--<span class="logo-default"></span> -->
					</a>
				</div>
				<!-- logo end -->
				<ul class="nav navbar-nav navbar-left in">
					<li><a href="#" class="menu-toggler sidebar-toggler"><i class="icon-menu"></i></a></li>
				</ul>
				
				<a class="menu-toggler responsive-toggler" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
					<span></span>
				</a>
				{{-- Optimized View File --}}
				@php
					// Optimized single query instead of two separate queries
					$userId = auth()->id();
					$nursingPermission = DB::table('user_role_permissions')->where(['member_id'=>$userId,'role_module_id'=>805])->exists();
					$notifications = DB::table('nursing_care_ipd_pharmacies as ncip')
						->select([
							'ncip.order_no',
							'ncip.ph_issue_by_name', 
							'ncip.uid',
							'ncip.status',
							'ic.patient_full_name',
							'ic.ip_id',
							'sw.name as sw_name',
							'ic.bed_name'
						])
						->join('ipd_consultations as ic', 'ncip.ipid', '=', 'ic.ip_id')
						->join('sub_wards as sw','ic.sub_ward_id','=','sw.id')
						->join('nursing_care_sub_ward_rights as ncswr', 'ncswr.sub_ward_id', '=', 'ic.sub_ward_id')
						->where('ncswr.user_id', $userId)
						->whereIn('ncip.status', [0, 1])
						->distinct()
						->get();

						
					
					// Separate collections efficiently
					$nursings = $notifications->where('status', 1);
					$pharmacies = $notifications->where('status', 0);
					
					
					
					// Calculate total badge count
					$totalNotifications = $nursings->count();
				@endphp

				<div class="top-menu">
					<ul class="nav navbar-nav pull-right">
						{{-- Notification Bell --}}
						<li class="dropdown dropdown-extended dropdown-notification" id="header_notification_bar">
							<a class="dropdown-toggle" 
							data-bs-toggle="dropdown" 
							data-hover="dropdown"
							data-close-others="true"
							aria-expanded="false">
								<i class="fa fa-bell-o" aria-hidden="true"></i>
								@if($totalNotifications > 0)
									<span class="badge headerBadgeColor1">{{ $totalNotifications }}</span>
								@endif
							</a>
							
							<ul class="dropdown-menu">
								<li class="external">
									<h3><span class="bold">Notifications</span></h3>
								</li>
								<li>
									<ul class="dropdown-menu-list small-slimscroll-style" data-handle-color="#637283">
										{{-- Nursing Notifications (Status 1) --}}
										@forelse($nursings as $nursing)
											<li>
												<a href="{{ url('pharmacy/transaction/sale/issue-to-patient/mrd/' . $nursing->uid) }}">
													<span class="time">{{ $nursing->order_no }}</span>
													<span class="details d-flex align-items-start gap-2">
														<span class="notification-icon circle purple-bgcolor">
															<i class="fa fa-user" aria-hidden="true"></i>
														</span>
														<span>
															Patient {{ $nursing->patient_full_name }} ({{ $nursing->ip_id }})'s medicine is on the way.
														</span>
													</span>
												</a>
											</li>
										@empty
											{{-- No nursing notifications to display --}}
										@endforelse

										@if($nursingPermission)
											@forelse($pharmacies as $pharmacy)
												<li>
													<a href="{{ url('pharmacy/transaction/sale/issue-to-patient/pharmacy/' . $pharmacy->uid) }}">
														<span class="time">{{ $pharmacy->order_no }}</span>
														<span class="details d-flex align-items-start gap-2">
															<span class="notification-icon circle purple-bgcolor">
																<i class="fa fa-user" aria-hidden="true"></i>
															</span>
															<span>
																A prescription has been issued from ward {{ $pharmacy->sw_name }}
																for patient {{ $pharmacy->patient_full_name }}
																on bed {{ $pharmacy->bed_name }}
															</span>
														</span>
													</a>
												</li>
											@empty
												{{-- No pharmacy notifications to display --}}
											@endforelse
										@endif

										{{-- Empty state --}}
										@if($totalNotifications === 0)
											<li class="text-center py-3">
												<span class="text-muted">No new notifications</span>
											</li>
										@endif
									</ul>
								</li>
							</ul>
						</li>
                        <li class="dropdown dropdown-extended dropdown-notification" id="header_notification_bar">
                            <a class="dropdown-toggle {{ $pendingServicesCount > 0 ? 'bell-highlight' : '' }}" 
                                data-bs-toggle="dropdown" 
                                data-hover="dropdown"
                                data-close-others="true"
                                aria-expanded="false">
                                <i class="fa fa-bell-o" aria-hidden="true"></i>
                                @if($pendingServicesCount > 0)
                                    <span class="badge headerBadgeColor1">{{ $pendingServicesCount }}</span>
                                @endif
                            </a>
                            
                            <ul class="dropdown-menu">
                                <li class="external">
                                    <h3><span class="bold">Pending Manual Services</span></h3>
                                </li>
                                
                                <li>
                                    <ul class="dropdown-menu-list small-slimscroll-style" data-handle-color="#637283">
                                        
                                        {{-- Pending Manual Services Notifications --}}
                                        @forelse($pendingServices as $service)
                                            <li>
                                                <a href="{{ url('admin/transaction/manage-ipd/'.$service->id.'/manual-service-approval/'.$service->ipd_consult_id) }}" 
                                                class="notification-item-pending">
                                                    
                                                    {{-- Time/Date --}}
                                                    <span class="time">{{ $service->created_at->format('d M, h:i A') }}</span>
                                                    
                                                    <span class="details d-flex align-items-start gap-2">
                                                        {{-- Highlighted Bulb Icon --}}
                                                        <span class="notification-icon circle yellow-bgcolor bulb-highlight">
                                                            <i class="fa fa-lightbulb-o" aria-hidden="true"></i>
                                                        </span>
                                                        
                                                        {{-- Notification Content --}}
                                                        <span class="notification-content">
                                                            <strong>Pending Approval</strong><br>
                                                            
                                                            {{-- Patient Info --}}
                                                            @if($service->ipdConsultation)
                                                                <small>
                                                                    Patient: <strong>{{ $service->ipdConsultation->patient_full_name }}</strong>
                                                                    @if($service->ipdConsultation->ip_id)
                                                                        (ID: {{ $service->ipdConsultation->ip_id }})
                                                                    @endif
                                                                </small><br>
                                                            @endif
                                                            
                                                            {{-- Created By --}}
                                                            @if($service->createdBy)
                                                                <small>Created by: {{ $service->createdBy->name }}</small><br>
                                                            @endif
                                                            
                                                            {{-- Service Details --}}
                                                            <small class="text-muted">
                                                                Service ID: #{{ $service->id }} | 
                                                                {{ $service->created_at->diffForHumans() }}
                                                            </small>
                                                        </span>
                                                    </span>
                                                </a>
                                            </li>
                                        @empty
                                            {{-- Empty state --}}
                                            <li class="text-center py-3">
                                                <span class="text-muted">
                                                    <i class="fa fa-check-circle" aria-hidden="true"></i><br>
                                                    No pending services
                                                </span>
                                            </li>
                                        @endforelse
                                        
                                    </ul>
                                </li>
                                
                                {{-- View All Link --}}
                                @if($pendingServicesCount > 0)
                                    <li class="external">
                                        <a href="{{ url('admin/transaction/manage-ipd/manual-service-approval') }}">
                                            View all pending services 
                                            <i class="fa fa-angle-right"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        <li class="dropdown dropdown-extended dropdown-notification">
                            <a class="dropdown-toggle" title="Bed Status"
                                data-bs-toggle="modal" 
                                data-bs-target="#bedAvailabilityModal">
                                    <i class="fa fa-bed text-success {{ $bedStatusCount > 0 ? 'text-success_X' : 'text-danger_X' }}" aria-hidden="true"></i>
                                    <span class="badge headerBadgeColor2" style="margin-right: -17px;">{{ $bedStatusCount }}</span>
                            </a>
                        </li>
                	</ul>
				</div>
				<!-- end mobile menu -->
				<!-- start header menu -->
				<div class="top-menu">
					<ul class="nav navbar-nav pull-right">
						<!-- start language menu -->
						<li class="dropdown language-switch">
							<a class="dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"> <img
									src="img/flags/gb.png" class="position-left" alt=""> Action <span
									class="fa fa-angle-down"></span>
							</a>
							<ul class="dropdown-menu">
								<li>
									<a href="#" data-bs-toggle="modal" data-bs-target="#uhid_daily_model">UHID</a>
								</li>
								<li>
									<a href="#" data-bs-toggle="modal" data-bs-target="#opid_daily_model">OPID</a>
								</li>
								<li>
									<a href="#" data-bs-toggle="modal" data-bs-target="#ipid_daily_model"> IPID</a>
								</li>
							</ul>
						</li>
						<!-- end language menu -->
						<!-- start manage user dropdown -->
						<li class="dropdown dropdown-user">
							<a class="dropdown-toggle" data-bs-toggle="dropdown" data-hover="dropdown"
								data-close-others="true">
								<img alt="" class="img-circle " src="img/dp.jpg" />
								<span class="username username-hide-on-mobile"> {{Auth()->User()->name}} </span>
								<i class="fa fa-angle-down"></i>
							</a>
							<ul class="dropdown-menu dropdown-menu-default">
								<li>
                                    <a href="#">
										<i class="icon-user"></i> Profile </a>
								</li>
								<li>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#change_password">
										<i class="fa fa-key"></i> Change Password </a>
								</li>
								<li>
                                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                                        @csrf

                                        <x-responsive-nav-link
                                            :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();"
                                            class="dropdown-item"
                                            style="display:flex; align-items:center; gap:8px;"
                                        >
                                            <i class="icon-logout"></i> {{ __('Log Out') }}
                                        </x-responsive-nav-link>
                                    </form>
                                </li>

							</ul>
						</li>
					</ul>
				</div>
			</div>
			<!-- alert popup box -->
			<div class="custome_alert hide">
				<span class="fa-exclamation-circle"></span>
				<span class="msg alert_message">This is warning alert!</span>
				<span class="close-btn">
					<span class="fa-times-circle"></span>
				</span>
			</div>
			<!-- close alert popup box -->
			<!-- success popup box -->
			<div class="custome_success hide">
				<span class="fa-exclamation-circle"></span>
				<span class="msg success_message">This is success alert!</span>
				<span class="close-btn">
					<span class="fa-times-circle"></span>
				</span>
			</div>
			<!-- close success popup box -->
			<!-- danger popup box -->
			<div class="custome_danger hide">
				<span class="fa-exclamation-circle"></span>
				<span class="msg danger_message">This is danger alert!</span>
				<span class="close-btn">
					<span class="fa-times-circle"></span>
				</span>
			</div>
			<!-- close danger popup box -->
		</div>
		<!-- end header -->
		<!-- start page container -->
		<div class="page-container">
			<!-- start sidebar menu -->
			@include('layouts.leftSidebar')
			<!-- end sidebar menu -->
			@yield('body_container')
		</div>
		<!-- end page container -->
		<!-- start footer -->
		<!-- open all global model here -->
		<!-- Open UHID Model -->
		<div class="modal fade" id="uhid_daily_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="exampleModalLabel">UHID</h4>
						<button type="button" class="btn-close" data-bs-dismiss="modal"
							aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> UHID</th>
                                        <th nowrap> Patient Name</th>
                                        <th nowrap> Admission Date</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
										$start_date = date('Y-m-d').' 00:00:00'; 
										$end_date =  date('Y-m-d').' 23:59:59';
										$current_patients = DB::table('patients')->select('id','patient_code','title','first_name','middle_name','last_name','created_at')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->where('patient_type','internal')->get();
                                        $i=1; if(count($current_patients)>0){foreach($current_patients as $current_patient){
                                        
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$current_patient->patient_code}}</td>
                                        <td nowrap>{{@$current_patient->title.' '.@$current_patient->first_name.' '.@$current_patient->middle_name.' '.@$current_patient->last_name}}</td>
                                        <td nowrap>{{@$current_patient->created_at}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
					</div>
				</div>
			</div>
		</div>
		<!-- Close UHID Model -->
		<!-- Open OPID Model -->
		<div class="modal fade" id="opid_daily_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="exampleModalLabel">OPID</h4>
						<button type="button" class="btn-close" data-bs-dismiss="modal"
							aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> Date</th>
                                        <th nowrap> UHID</th>
                                        <th nowrap> OPID</th>
										<th nowrap> Patient Name</th>
										<th nowrap> Company</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
										$opidConsultations = DB::table('opd_consultations as oc')
										                    ->select('oc.created_at','member_code','op_id','first_name','middle_name','last_name','doctor_id','company_id','consultation_id','tm.credit_compay')
															->leftJoin('tpa_masters as tm','oc.company_id','tm.id')
										                    ->where('oc.created_at','>', $start_date)->where('oc.created_at','<', $end_date)->where('oc.consultation_type','internal')->get();
										
                                        $i=1; 
                                        if(count($opidConsultations)>0)
                                        {
                                            foreach($opidConsultations as $opdRow)
                                            {
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$opdRow->created_at}}</td>
                                        <td nowrap>{{@$opdRow->member_code}}</td>
                                        <td nowrap>{{@$opdRow->op_id}}</td>
										<td nowrap>{{@$opdRow->first_name.' '.@$opdRow->middle_name.' '.@$opdRow->last_name}}</td>
										<td nowrap>{{@$opdRow->credit_compay}}</td>
									</tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
					</div>
				</div>
			</div>
		</div>
		<!-- Close OPID Model -->
		<!-- Open IPID Model -->
		<div class="modal fade" id="ipid_daily_model" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="exampleModalLabel">IPID</h4>
						<button type="button" class="btn-close" data-bs-dismiss="modal"
							aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th nowrap>#</th>
                                        <th nowrap> Date</th>
                                        <th nowrap> UHID</th>
                                        <th nowrap> IPID</th>
										<th nowrap> Patient Name</th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
										$ipidConsultations = DB::table('ipd_consultations')
										                    ->select('created_at','member_code','ip_id','patient_full_name','first_name','middle_name','last_name')
										                    ->where(['status'=>1,'consultation_type'=>'internal'])->get();

                                        $i=1; 
                                        if(count($ipidConsultations)>0)
                                        {
                                            foreach($ipidConsultations as $ipdRow)
                                            {
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$ipdRow->created_at}}</td>
                                        <td nowrap>{{@$ipdRow->member_code}}</td>
                                        <td nowrap>{{@$ipdRow->ip_id}}</td>
										<td nowrap>{{@$ipdRow->patient_full_name}}</td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
					</div>
				</div>
			</div>
		</div>
		<!-- Close IPID Model -->
		<!-- Open Change Password Model -->
		<div class="modal fade" id="change_password" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="margin-top:100px;">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="exampleModalLabel">Change Password</h4>
						<button type="button" class="btn-close" data-bs-dismiss="modal"
							aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="col-md-12 col-sm-12">
							<form method="post" class="submit_form" action="{{url('change-password')}}">
								@csrf()
								<div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-3 col-md-3 control-label">User </label>
                                        <div class="col-lg-3 col-md-3">
                                        	<input type="text" class="form-control" name="from_date" value="{{strtoupper(Auth()->User()->name)}}" readonly>
                                        </div>
                                        <label class="col-lg-3 col-md-3 control-label">Old Password </label>
                                        <div class="col-lg-3 col-md-3">
                                        	<input type="password" class="form-control" name="old_password">
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label class="col-lg-3 col-md-3 control-label">New Password </label>
                                        <div class="col-lg-3 col-md-3">
                                        	<input type="password" class="form-control" name="new_password">
                                        </div>
                                        <label class="col-lg-3 col-md-3 control-label">Confirm Password </label>
                                        <div class="col-lg-3 col-md-3">
                                        	<input type="password" class="form-control" name="confirmed">
                                        </div>
                                    </div>
									<div class="form-group row">
                                        <label class="col-lg-11 col-md-11 control-label">	  </label>
                                        <div class="col-lg-1 col-md-1">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        </div>
                                    </div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Close Change Password Model -->
        {{-- open model for bed status --}}
        <div class="modal fade" id="bedAvailabilityModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-xl bed-modal-full">
                <div class="modal-content">

                    <div class="modal-header">
                        <h4 class="modal-title">
                            <i class="fa fa-bed"></i> Bed Availability Dashboard
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4">

                        <!-- Legend -->
                        <div class="bed-legend mb-4">
                            <span class="legend available">Available</span>
                            <span class="legend occupied">Occupied</span>
                        </div>

                        <!-- Dashboard -->
                        <div id="bed-dashboard-content">
                            <div class="loading-spinner">
                                <i class="fa fa-spinner fa-spin"></i>
                                <p class="mt-3">Loading beds...</p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
        {{-- close model for bed status --}}
		<!-- close all global model here -->

		<div class="page-footer" style="background-color:#007d9e;">
			<div class="page-footer-inner" style="color:white;"> Developed and Designed BY 
				<a href="#" target="_top" class="makerCss"style="color:white;">THE HOSPICARES</a>
			</div>
			<div class="scroll-to-top">
				<i class="icon-arrow-up"></i>
			</div>
		</div>
		<!-- end footer -->
	</div>


	<!-- start js include path -->
	<script src="{{url('')}}/assets/bundles/jquery/jquery.min.js"></script>
    <script src="{{url('')}}/assets/js/jqueryDropdownSearch/jquery.searchableSelect.js"></script>
	<script src="{{url('')}}/assets/custom.js"></script>
	<script src="{{url('')}}/assets/lab_custom.js"></script>
	<script src="{{url('')}}/assets/opd_custom.js"></script>
	<script src="{{url('')}}/assets/ipd_custom.js"></script>
	<script src="{{url('')}}/assets/admin_custom.js"></script>
	<script src="{{url('')}}/assets/pharmacy_custom.js"></script>
	<script src="{{url('')}}/assets/mrd.js"></script>
	<script src="{{url('')}}/assets/diagnostic.js"></script>
	<script src="{{url('')}}/assets/ot_custom.js"></script>
	<script src="{{url('')}}/assets/mediclaim_custom.js"></script>
	<script src="{{url('')}}/assets/store_custom.js"></script>
	<script src="{{url('')}}/assets/globalCustom.js"></script>
	<script src="{{url('')}}/assets/account_custom.js"></script>
	<script src="{{url('')}}/assets/complain_custom.js"></script>
	<!-- custom folder js files -->
	<script src="{{url('')}}/assets/js/custom_js/timePicker.js"></script>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
	<!-- xlsx cdn link -->

    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.mini.min.js"></script>
	<!-- other script -->
	<script src="{{url('')}}/assets/bundles/jquery.slimscroll/jquery.slimscroll.js"></script>
	<!-- bootstrap -->
	<script src="{{url('')}}/assets/bundles/bootstrap/js/bootstrap.min.js"></script>
	<script src="{{url('')}}/assets/bundles/bootstrap-switch/js/bootstrap-switch.min.js"></script>
	<!-- counterup -->
	<!-- Common js-->
	<script src="{{url('')}}/assets/app.js"></script>
	<script src="{{url('')}}/assets/layout.js"></script>
	<script src="{{url('')}}/assets/theme-color.js"></script>
	<!-- material -->
	<!-- Summernote -->
    <script src="{{url('')}}/assets/bundles/summernote/summernote.js"></script>
    <script src="{{url('')}}/assets/data/summernote-data.js"></script>
	<script src="{{url('')}}/assets/bundles/flatpicker/js/flatpicker.min.js"></script>
	<script src="{{url('')}}/assets/data/date-time.init.js"></script>
	<script>
		$('.searchWithDropDown').searchableSelect();
		initSample();
	</script>
    <script>
        toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "preventDuplicates": true,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "3000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
        };
    </script>
	<script>
        class MultiSelectDropdown {
            constructor(elementId, options = {}) {
                this.element = document.getElementById(elementId);
                this.options = options;
                this.selectedValues = [];
                this.allOptions = [];
                this.filteredOptions = [];
                this.isOpen = false;
                
                this.init();
            }
            
            init() {
                this.setupEventListeners();
                if (this.options.data) {
                    this.setOptions(this.options.data);
                }
            }
            
            setupEventListeners() {
                const input = this.element.querySelector('.multi-select-input');
                const searchInput = this.element.querySelector('.multi-select-search input');
                const selectAllCheckbox = this.element.querySelector('.select-all-option input');
                
                input.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.toggle();
                });
                
                searchInput.addEventListener('input', (e) => {
                    this.filterOptions(e.target.value);
                });
                
                selectAllCheckbox.addEventListener('change', (e) => {
                    this.selectAll(e.target.checked);
                });
                
                document.addEventListener('click', (e) => {
                    if (!this.element.contains(e.target)) {
                        this.close();
                    }
                });
                
                input.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.toggle();
                    } else if (e.key === 'Escape') {
                        this.close();
                    }
                });
            }
            
            setOptions(data) {
                this.allOptions = data.map((item, index) => ({
                    id: item.id || index,
                    value: item.value || item,
                    text: item.text || item,
                    selected: item.selected || false
                }));
                
                this.filteredOptions = [...this.allOptions];
                this.renderOptions();
                this.updateSelectedFromOptions();
            }
            
            renderOptions() {
                const optionsContainer = this.element.querySelector('.multi-select-options');
                const existingOptions = optionsContainer.querySelectorAll('.multi-select-option:not(.select-all-option)');
                
                existingOptions.forEach(option => option.remove());
                
                if (this.filteredOptions.length === 0) {
                    const noResults = document.createElement('div');
                    noResults.className = 'no-results';
                    noResults.textContent = 'No results found';
                    optionsContainer.appendChild(noResults);
                    return;
                }
                
                const noResults = optionsContainer.querySelector('.no-results');
                if (noResults) noResults.remove();
                
                this.filteredOptions.forEach(option => {
                    const optionElement = this.createOptionElement(option);
                    optionsContainer.appendChild(optionElement);
                });
                
                this.updateSelectAllState();
            }
            
            createOptionElement(option) {
                const optionDiv = document.createElement('div');
                optionDiv.className = 'multi-select-option';
                if (option.selected) {
                    optionDiv.classList.add('selected');
                }
                
                optionDiv.innerHTML = `
                    <input type="checkbox" id="option-${option.id}" ${option.selected ? 'checked' : ''}>
                    <label for="option-${option.id}">${option.text}</label>
                `;
                
                const checkbox = optionDiv.querySelector('input');
                checkbox.addEventListener('change', (e) => {
                    e.stopPropagation();
                    this.toggleOption(option.id, e.target.checked);
                });
                
                optionDiv.addEventListener('click', (e) => {
                    if (e.target.type !== 'checkbox') {
                        checkbox.checked = !checkbox.checked;
                        this.toggleOption(option.id, checkbox.checked);
                    }
                });
                
                return optionDiv;
            }
            
            toggleOption(optionId, selected) {
                const option = this.allOptions.find(opt => opt.id === optionId);
                if (option) {
                    option.selected = selected;
                    this.updateSelectedValues();
                    this.renderSelectedTags();
                    this.updateSelectAllState();
                    
                    if (this.options.onChange) {
                        this.options.onChange(this.selectedValues);
                    }
                }
            }
            
            selectAll(selectAll) {
                this.filteredOptions.forEach(option => {
                    const allOption = this.allOptions.find(opt => opt.id === option.id);
                    if (allOption) {
                        allOption.selected = selectAll;
                    }
                });
                
                this.updateSelectedValues();
                this.renderSelectedTags();
                this.renderOptions();
                
                if (this.options.onChange) {
                    this.options.onChange(this.selectedValues);
                }
            }
            
            updateSelectAllState() {
                const selectAllCheckbox = this.element.querySelector('.select-all-option input');
                const visibleOptions = this.filteredOptions;
                const selectedVisible = visibleOptions.filter(opt => opt.selected).length;
                
                if (selectedVisible === 0) {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = false;
                } else if (selectedVisible === visibleOptions.length) {
                    selectAllCheckbox.checked = true;
                    selectAllCheckbox.indeterminate = false;
                } else {
                    selectAllCheckbox.checked = false;
                    selectAllCheckbox.indeterminate = true;
                }
            }
            
            updateSelectedValues() {
                this.selectedValues = this.allOptions
                    .filter(option => option.selected)
                    .map(option => ({
                        id: option.id,
                        value: option.value,
                        text: option.text
                    }));
            }
            
            updateSelectedFromOptions() {
                this.updateSelectedValues();
                this.renderSelectedTags();
            }
            
            renderSelectedTags() {
                const input = this.element.querySelector('.multi-select-input');
                const placeholder = input.querySelector('.placeholder-text');
                
                const existingTags = input.querySelectorAll('.selected-tag');
                existingTags.forEach(tag => tag.remove());
                
                if (this.selectedValues.length === 0) {
                    if (placeholder) {
                        placeholder.style.display = 'inline';
                    }
                } else {
                    if (placeholder) {
                        placeholder.style.display = 'none';
                    }
                    
                    this.selectedValues.forEach(value => {
                        const tag = this.createSelectedTag(value);
                        input.appendChild(tag);
                    });
                }
            }
            
            createSelectedTag(value) {
                const tag = document.createElement('div');
                tag.className = 'selected-tag';
                tag.innerHTML = `
                    ${value.text}
                    <span class="remove-tag" data-id="${value.id}">&times;</span>
                `;
                
                const removeBtn = tag.querySelector('.remove-tag');
                removeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.removeSelection(value.id);
                });
                
                return tag;
            }
            
            removeSelection(optionId) {
                const option = this.allOptions.find(opt => opt.id === optionId);
                if (option) {
                    option.selected = false;
                    this.updateSelectedValues();
                    this.renderSelectedTags();
                    this.renderOptions();
                    
                    if (this.options.onChange) {
                        this.options.onChange(this.selectedValues);
                    }
                }
            }
            
            filterOptions(searchTerm) {
                const term = searchTerm.toLowerCase().trim();
                
                if (term === '') {
                    this.filteredOptions = [...this.allOptions];
                } else {
                    this.filteredOptions = this.allOptions.filter(option =>
                        option.text.toLowerCase().includes(term) ||
                        option.value.toLowerCase().includes(term)
                    );
                }
                
                this.renderOptions();
            }
            
            toggle() {
                if (this.isOpen) {
                    this.close();
                } else {
                    this.open();
                }
            }
            
            open() {
                this.element.classList.add('open');
                this.element.querySelector('.multi-select-options').style.display = 'block';
                this.element.querySelector('.multi-select-search input').focus();
                this.isOpen = true;
            }
            
            close() {
                this.element.classList.remove('open');
                this.element.querySelector('.multi-select-options').style.display = 'none';
                this.element.querySelector('.multi-select-search input').value = '';
                this.filteredOptions = [...this.allOptions];
                this.renderOptions();
                this.isOpen = false;
            }
            
            getSelected() {
                return this.selectedValues;
            }
            
            setSelected(values) {
                this.allOptions.forEach(option => option.selected = false);
                
                values.forEach(value => {
                    const option = this.allOptions.find(opt => 
                        opt.id === value || opt.value === value || opt.text === value
                    );
                    if (option) {
                        option.selected = true;
                    }
                });
                
                this.updateSelectedFromOptions();
                this.renderOptions();
            }
            
            clear() {
                this.allOptions.forEach(option => option.selected = false);
                this.updateSelectedFromOptions();
                this.renderOptions();
                
                if (this.options.onChange) {
                    this.options.onChange([]);
                }
            }
        }
        
        $(document).ready(function() {
            if (document.getElementById('countries')) {
                window.countriesDropdown = new MultiSelectDropdown('countries', {
                    onChange: function(selected) { console.log('Countries selected:', selected); }
                });
            }
            if (document.getElementById('specialties')) {
                window.specialtiesDropdown = new MultiSelectDropdown('specialties', {
                    onChange: function(selected) { console.log('Specialties selected:', selected); }
                });
            }
            if (document.getElementById('departments')) {
                window.departmentsDropdown = new MultiSelectDropdown('departments', {
                    onChange: function(selected) { console.log('Departments selected:', selected); }
                });
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#bedAvailabilityModal').on('show.bs.modal', function (e) {
                loadBedAvailability();
            });
            
            function loadBedAvailability() {
                $('#bed-dashboard-content').html(`
                    <div class="loading-spinner">
                        <i class="fa fa-spinner fa-spin"></i>
                        <p class="mt-3">Loading beds...</p>
                    </div>
                `);

                $.ajax({
                    url: "{{ url('ipd/transaction/get-bed-availability') }}",
                    method: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            renderBedDashboard(response.data);
                        } else {
                            showEmptyState('Failed to load bed data');
                        }
                    },
                    error: function(xhr, status, error) {
                        showEmptyState('Failed to load bed data. Please try again.');
                    }
                });
            }
            
            function renderBedDashboard(departments) {
                if (!departments || departments.length === 0) {
                    showEmptyState('No departments found');
                    return;
                }
                
                let html = '';
                
                departments.forEach(function(department) {
                    html += `
                        <div class="department-section">
                            <div class="department-header">
                                <h5 class="department-title">
                                    <i class="fa fa-hospital-o"></i>
                                    ${department.name}
                                </h5>
                                <div class="department-stats">
                                    <span class="stat-badge total">Total: ${department.total}</span>
                                    <span class="stat-badge available-stat">Available: ${department.available}</span>
                                    <span class="stat-badge occupied-stat">Occupied: ${department.occupied}</span>
                                </div>
                            </div>
                            <div class="beds-grid">
                    `;
                    
                    department.beds.forEach(function(bed) {
                        html += renderBedCard(bed);
                    });
                    
                    html += `</div></div>`;
                });
                
                $('#bed-dashboard-content').html(html);
                
                $('.bed-card').on('click', function() {
                    const bedId   = $(this).data('bed-id');
                    const bedStatus = $(this).data('status');
                });
            }
            
            function renderBedCard(bed) {
                const statusClass = bed.status.toLowerCase();
                const patientInfo = bed.patient_name ? `
                    <div class="bed-patient-name" title="${bed.patient_name}">${bed.patient_name}</div>
                    <div class="bed-patient-name" title="${bed.ipid}">${bed.ipid}</div>
                    <div class="bed-duration">${bed.duration || ''}</div>
                ` : '';
                
                return `
                    <div class="bed-card ${statusClass}" data-bed-id="${bed.id}" data-status="${bed.status}">
                        <div class="bed-icon"><i class="fa fa-bed"></i></div>
                        <div class="bed-ward-label">${bed.consultation_type}</div>
                        <div class="bed-ward-label">${bed.sw_name}</div>
                        <div class="bed-number">${bed.bed_number}</div>
                        <span class="bed-status-badge ${statusClass}">${bed.status}</span>
                        ${patientInfo}
                    </div>
                `;
            }
            
            function showEmptyState(message) {
                $('#bed-dashboard-content').html(`
                    <div class="empty-state">
                        <i class="fa fa-bed"></i>
                        <p>${message}</p>
                    </div>
                `);
            }
        });
    </script>

	{{-- ✅ ONLY CHANGE: @stack('scripts') added here so child blades
	     can push scripts AFTER jQuery and Bootstrap have fully loaded.
	     This fixes datepicker, print, excel and any other JS that
	     depends on jQuery being available. --}}
	@stack('scripts')

	<!-- chart js -->
</body>

</html>
