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
				<!-- end mobile menu -->
				<!-- start header menu -->
				<div class="top-menu">
					<ul class="nav navbar-nav pull-right">
					    <li class="dropdown dropdown-extended dropdown-notification" id="header_notification_bar">
							<a class="dropdown-toggle" href="{{url('complain/transaction/my-complain')}}">
								<i class="fa fa-bell-o"></i>
								<span class="badge headerBadgeColor1"> {{$pendingComplains}} </span>
							</a>
							<ul class="dropdown-menu">
								<!-- <li class="external">
									<h3><span class="bold">Notifications</span></h3>
									<span class="notification-label purple-bgcolor">New 6</span>
								</li> -->
								<!-- <li>
									<ul class="dropdown-menu-list small-slimscroll-style" data-handle-color="#637283">
										<li>
											<a href="javascript:;">
												<span class="time">just now</span>
												<span class="details">
													<span class="notification-icon circle deepPink-bgcolor"><i
															class="fa fa-check"></i></span>
													Congratulations!. </span>
											</a>
										</li>
									</ul>
									<div class="dropdown-menu-footer">
										<a href="javascript:void(0)"> All notifications </a>
									</div>
								</li> -->
							</ul>
						</li>
						<!-- start language menu -->
						<!-- <li class="dropdown language-switch">
							<a class="dropdown-toggle" href="{{url('main-dashboard')}}"> Main Dashboard 
							</a>
						</li> -->
						<!-- end language menu -->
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
								<!-- <li>
									<a href="#">
										<i class="icon-settings"></i> Settings
									</a>
								</li>
								<li>
									<a href="#">
										<i class="icon-directions"></i> Help
									</a>
								</li>
								<li class="divider"> </li>
								<li>
									<a href="#">
										<i class="icon-lock"></i> Lock
									</a>
								</li> -->
								<li>
                                    <a href="#">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf

                                            <x-responsive-nav-link :href="route('logout')"
                                                    onclick="event.preventDefault();
                                                                this.closest('form').submit();">
                                                <i class="icon-logout"></i>{{ __('Log Out') }}
                                            </x-responsive-nav-link>
                                        </form>
                                    </a>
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
			<!-- start horizontal menu -->
			<?php //include('layouts.navigation');?>
			<!-- end horizontal menu -->
		</div>
		<!-- end header -->
		<!-- start page container -->
		<div class="page-container">
			<!-- start sidebar menu -->
			@include('layouts.leftSidebar')
			<!-- end sidebar menu -->
			
            <div class="page-content-wrapper">
                <div class="page-content">
                    <div class="page-bar">
                        <div class="page-title-breadcrumb">
                            <div class=" pull-left">
                                <div class="page-title">Dashboard</div>
                            </div>
                            <ol class="breadcrumb page-breadcrumb pull-right">
                                <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                                        href="#">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                                </li>
                                <li class="active">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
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
                                        <th nowrap> UHID
                                            <!-- <input type="text" name="search_uhid" placeholder="UHID" class="form-control search_uhid">  -->
                                        </th>
                                        <th nowrap> Patient Name
                                            <!-- <input type="text" name="search_patient_name" placeholder="Patient Name " class="form-control search_patient_name"> -->
                                        </th>
                                        <th nowrap> Admission Date
                                            <!-- <input type="text" name="search_create_at" placeholder="Addmisstion" class="form-control search_create_at">   -->
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
										$start_date = date('Y-m-d').' 00:00:00'; 
										$end_date =  date('Y-m-d').' 23:59:59';
										$current_patients = DB::table('patients')->select('id','patient_code','title','first_name','middle_name','last_name','created_at')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->where('patient_type','internal')->get();
                                        // print_r($current_patients);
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
										<!--<th nowrap> Doctor</th>-->
										<th nowrap> Company</th>
										<!--<th nowrap> OPD Type</th>-->
                                    </tr>
                                </thead>
                                <tbody class="opd_table_response_data">
                                    <?php 
										$opidConsultations = DB::table('opd_consultations')
										                    ->select('created_at','member_code','op_id','first_name','middle_name','last_name','doctor_id','company_id','consultation_id')
										                    ->where('created_at','>', $start_date)->where('created_at','<', $end_date)->where('consultation_type','internal')->get();
										
                                        $i=1; 
                                        if(count($opidConsultations)>0)
                                        {
                                            foreach($opidConsultations as $opdRow)
                                            {
                                                // $opdMember = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where(['member_code'=>@$opdRow->doctor_id])->first();
        										$opdCompany = DB::table('tpa_masters')->select('id','credit_compay')->where(['id'=>$opdRow->company_id])->first();
        								// 		$consult = DB::table('consultation_types')->select('id','name')->where(['id'=>$opdRow->consultation_id])->first();
                                        
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$opdRow->created_at}}</td>
                                        <td nowrap>{{@$opdRow->member_code}}</td>
                                        <td nowrap>{{@$opdRow->op_id}}</td>
										<td nowrap>{{@$opdRow->first_name.' '.@$opdRow->middle_name.' '.@$opdRow->last_name}}</td>
										<!--<td nowrap>Dr. {{$opdMember->first_name.' '.$opdMember->middle_name.' '.$opdMember->last_name}}</td>-->
										<td nowrap>{{$opdCompany->credit_compay}}</td>
										<!--<td nowrap>{{$consult->name}}</td>-->
										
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
										<!--<th nowrap> Doctor</th>-->
										<!--<th nowrap> Room/Bed</th>-->
										<!--<th nowrap> Company</th>-->
										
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
                                                // $ipdMember = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where(['member_code'=>@$opdRow->doctor_id])->first();
        										//$ipdCompany = DB::table('tpa_masters')->select('id','credit_compay')->where(['id'=>$ipdRow->company_id])->first();
        										
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$ipdRow->created_at}}</td>
                                        <td nowrap>{{@$ipdRow->member_code}}</td>
                                        <td nowrap>{{@$ipdRow->ip_id}}</td>
										<td nowrap>{{@$ipdRow->patient_full_name}}</td>
										<!--<td nowrap>Dr. {{$ipdMember->first_name.' '.$ipdMember->middle_name.' '.$ipdMember->last_name}}</td>-->
										<td nowrap>{{@$ipdRow->bed_name}}</td>
										<td nowrap>{{$ipdRow->company_name}}</td>
										
										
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
	<script src="{{url('public')}}/assets/custom.js"></script>
	<script src="{{url('public')}}/assets/lab_custom.js"></script>
	<script src="{{url('public')}}/assets/opd_custom.js"></script>
	<script src="{{url('public')}}/assets/ipd_custom.js"></script>
	<script src="{{url('public')}}/assets/admin_custom.js"></script>
	<script src="{{url('public')}}/assets/pharmacy_custom.js"></script>
	<script src="{{url('public')}}/assets/mrd.js"></script>
	<script src="{{url('public')}}/assets/diagnostic.js"></script>
	<script src="{{url('public')}}/assets/ot_custom.js"></script>
	<script src="{{url('public')}}/assets/mediclaim_custom.js"></script>
	<script src="{{url('public')}}/assets/store_custom.js"></script>
	<script src="{{url('public')}}/assets/globalCustom.js"></script>
	<script src="{{url('public')}}/assets/account_custom.js"></script>
	<script src="{{url('public')}}/assets/complain_custom.js"></script>
	<!-- custom folder js files -->
	<script src="{{url('')}}/assets/js/custom_js/timePicker.js"></script>
	<!-- xlsx cdn link -->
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
	<!--<script src="{{url('')}}/assets/bundles/material/material.min.js"></script>-->
	<script src="{{url('')}}/assets/bundles/flatpicker/js/flatpicker.min.js"></script>
	<script src="{{url('')}}/assets/data/date-time.init.js"></script>
	<script>
		$('.searchWithDropDown').searchableSelect();
		initSample();
	</script>
	<!-- chart js -->
</body>

</html>