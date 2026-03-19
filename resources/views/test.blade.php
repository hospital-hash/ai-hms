@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
	<div class="page-content">
		<div class="page-bar">
			<div class="page-title-breadcrumb">
				<div class=" pull-left">
					<div class="page-title">Doctor List</div>
				</div>
				<ol class="breadcrumb page-breadcrumb pull-right">
					<li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
							href="index.html">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
					</li>
					<li><a class="parent-item" href="#">Doctors</a>&nbsp;<i class="fa fa-angle-right"></i>
					</li>
					<li class="active">Doctor List</li>
				</ol>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div class="tabbable-line">
					<!-- <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#tab1" data-bs-toggle="tab"> List View </a>
                        </li>
                        <li>
                            <a href="#tab2" data-bs-toggle="tab"> Grid View </a>
                        </li>
                    </ul> -->
					<ul class="nav customtab nav-tabs" role="tablist">
						<li class="nav-item"><a href="#tab1" class="nav-link active" data-bs-toggle="tab">List
								View</a></li>
						<li class="nav-item"><a href="#tab2" class="nav-link" data-bs-toggle="tab">Grid
								View</a></li>
					</ul>
					<div class="tab-content">
						<div class="tab-pane active fontawesome-demo" id="tab1">
							<div class="row">
								<div class="col-md-12">
									<div class="card">
										<div class="card-head">
											<header></header>
											<div class="tools">
												<a class="fa fa-repeat btn-color box-refresh"
													href="javascript:;"></a>
												<a class="t-collapse btn-color fa fa-chevron-down"
													href="javascript:;"></a>
												<a class="t-close btn-color fa fa-times"
													href="javascript:;"></a>
											</div>
										</div>
										<div class="card-body ">
											<div class="row">
												<div class="col-md-6 col-sm-6 col-xs-6">
													<div class="btn-group">
														<a href="add_doctor_material.html" id="addRow"
															class="btn btn-info">
															Add New <i class="fa fa-plus"></i>
														</a>
													</div>
												</div>
												<div class="col-md-6 col-sm-6 col-xs-6">
													<div class="btn-group pull-right">
														<a class="btn deepPink-bgcolor  btn-outline dropdown-toggle"
															data-bs-toggle="dropdown">Tools
															<i class="fa fa-angle-down"></i>
														</a>
														<ul class="dropdown-menu pull-right">
															<li>
																<a href="javascript:;">
																	<i class="fa fa-print"></i> Print </a>
															</li>
															<li>
																<a href="javascript:;">
																	<i class="fa fa-file-pdf-o"></i> Save as
																	PDF </a>
															</li>
															<li>
																<a href="javascript:;">
																	<i class="fa fa-file-excel-o"></i>
																	Export to Excel </a>
															</li>
														</ul>
													</div>
												</div>
											</div>
											<div class="table-scrollable">
												<table
													class="table table-hover table-checkable order-column full-width"
													id="example4">
													<thead>
														<tr>
															<th></th>
															<th> Name </th>
															<th> Department </th>
															<th> Specialization </th>
															<th> Degree </th>
															<th> Mobile </th>
															<th> Email </th>
															<th>Joining Date</th>
															<th> Action </th>
														</tr>
													</thead>
													<tbody>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc1.jpg" alt="">
															</td>
															<td>Dr.Rajesh</td>
															<td class="left">General surgery</td>
															<td class="left">18</td>
															<td class="left">MBBS,MD</td>
															<td><a href="tel:4444565756">
																	4444565756 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#fb88938e839e89bb9c969a9297d5989496">
																	<span class="__cf_email__" data-cfemail="daa8bbb0bfa9b29abdb7bbb3b6f4b9b5b7">[email&#160;protected]</span> </a></td>
															<td class="left">22 Feb 2000</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc10.jpg" alt="">
															</td>
															<td>Dr.Pooja Patel</td>
															<td class="left">Cardiology</td>
															<td class="left">5</td>
															<td class="left">M.D.</td>
															<td><a href="tel:444786876">
																	444786876 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#47342f323f223507202a262e2b6924282a">
																	<span class="__cf_email__" data-cfemail="bfcfd0d0d5deffd8d2ded6d391dcd0d2">[email&#160;protected]</span> </a></td>
															<td class="left">27 Aug 2005</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc2.jpg" alt="">
															</td>
															<td>Dr.Sarah Smith</td>
															<td class="left">Anaesthetics</td>
															<td class="left">15</td>
															<td class="left">MBBS,DGO,MD</td>
															<td><a href="tel:44455546456">
																	44455546456 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#bfccd7cac7dacdffd8d2ded6d391dcd0d2">
																	<span class="__cf_email__" data-cfemail="61120013000921060c00080d4f020e0c">[email&#160;protected]</span> </a></td>
															<td class="left">05 Jun 2011</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc3.jpg" alt="">
															</td>
															<td>Dr.John Deo</td>
															<td class="left">Dentist</td>
															<td class="left">23</td>
															<td class="left">BDS,MDS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#eb98839e938e99ab8c868a8287c5888486">
																	<span class="__cf_email__" data-cfemail="6f050007012f08020e0603410c0002">[email&#160;protected]</span> </a></td>
															<td class="left">15 Feb 2012</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc4.jpg" alt="">
															</td>
															<td>Dr.Jay Soni</td>
															<td class="left">General</td>
															<td class="left">10</td>
															<td class="left">BHMS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#96e5fee3eef3e4d6f1fbf7fffab8f5f9fb">
																	<span class="__cf_email__" data-cfemail="701b151e1830171d11191c5e131f1d">[email&#160;protected]</span> </a></td>
															<td class="left">12 Nov 2012</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc5.jpg" alt="">
															</td>
															<td>Dr.Jacob Ryan</td>
															<td class="left">Urology</td>
															<td class="left">14</td>
															<td class="left">MBBS,MS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#4b38233e332e390b2c262a222765282426">
																	<span class="__cf_email__" data-cfemail="a5cfcacdcbd6cacbe5c2c8c4ccc98bc6cac8">[email&#160;protected]</span> </a></td>
															<td class="left">03 Dec 2001</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc6.jpg" alt="">
															</td>
															<td>Dr.Megha Trivedi</td>
															<td class="left">Gynaecology</td>
															<td class="left">7</td>
															<td class="left">MBBS,MS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#4132293439243301262c20282d6f222e2c">
																	<span class="__cf_email__" data-cfemail="ef828a88878eaf88828e8683c18c8082">[email&#160;protected]</span> </a></td>
															<td class="left">17 Mar 2013</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc1.jpg" alt="">
															</td>
															<td>Dr.Rajesh</td>
															<td class="left">General surgery</td>
															<td class="left">18</td>
															<td class="left">MBBS,MD</td>
															<td><a href="tel:4444565756">
																	4444565756 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#26554e535e435466414b474f4a0845494b">
																	<span class="__cf_email__" data-cfemail="3d4f5c57584e557d5a505c5451135e5250">[email&#160;protected]</span> </a></td>
															<td class="left">22 Feb 2000</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<button class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</button>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc10.jpg" alt="">
															</td>
															<td>Dr.Pooja Patel</td>
															<td class="left">Cardiology</td>
															<td class="left">5</td>
															<td class="left">M.D.</td>
															<td><a href="tel:444786876">
																	444786876 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#483b203d302d3a082f25292124662b2725">
																	<span class="__cf_email__" data-cfemail="780817171219381f15191114561b1715">[email&#160;protected]</span> </a></td>
															<td class="left">27 Aug 2005</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<a href="javasctipt().html"
																	class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</a>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc2.jpg" alt="">
															</td>
															<td>Dr.Sarah Smith</td>
															<td class="left">Anaesthetics</td>
															<td class="left">15</td>
															<td class="left">MBBS,DGO,MD</td>
															<td><a href="tel:44455546456">
																	44455546456 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#64170c111c0116240309050d084a070b09">
																	<span class="__cf_email__" data-cfemail="65160417040d250208040c094b060a08">[email&#160;protected]</span> </a></td>
															<td class="left">05 Jun 2011</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<a href="javasctipt().html"
																	class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</a>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc3.jpg" alt="">
															</td>
															<td>Dr.John Deo</td>
															<td class="left">Dentist</td>
															<td class="left">23</td>
															<td class="left">BDS,MDS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#c3b0abb6bba6b183a4aea2aaafeda0acae">
																	<span class="__cf_email__" data-cfemail="402a2f282e00272d21292c6e232f2d">[email&#160;protected]</span> </a></td>
															<td class="left">15 Feb 2012</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<a href="javasctipt().html"
																	class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</a>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc4.jpg" alt="">
															</td>
															<td>Dr.Jay Soni</td>
															<td class="left">General</td>
															<td class="left">10</td>
															<td class="left">BHMS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#95e6fde0edf0e7d5f2f8f4fcf9bbf6faf8">
																	<span class="__cf_email__" data-cfemail="4a212f24220a2d272b232664292527">[email&#160;protected]</span> </a></td>
															<td class="left">12 Nov 2012</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<a href="javasctipt().html"
																	class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</a>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc5.jpg" alt="">
															</td>
															<td>Dr.Jacob Ryan</td>
															<td class="left">Urology</td>
															<td class="left">14</td>
															<td class="left">MBBS,MS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#94e7fce1ecf1e6d4f3f9f5fdf8baf7fbf9">
																	<span class="__cf_email__" data-cfemail="563c393e3825393816313b373f3a7835393b">[email&#160;protected]</span> </a></td>
															<td class="left">03 Dec 2001</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<a href="javasctipt().html"
																	class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</a>
															</td>
														</tr>
														<tr class="odd gradeX">
															<td class="patient-img">
																<img src="{{url('assets')}}/img/doc/doc6.jpg" alt="">
															</td>
															<td>Dr.Megha Trivedi</td>
															<td class="left">Gynaecology</td>
															<td class="left">7</td>
															<td class="left">MBBS,MS</td>
															<td><a href="tel:444543564">
																	444543564 </a></td>
															<td><a href="https://radixtouch.com/cdn-cgi/l/email-protection#15667d606d7067557278747c793b767a78">
																	<span class="__cf_email__" data-cfemail="5f323a38373e1f38323e3633713c3032">[email&#160;protected]</span> </a></td>
															<td class="left">17 Mar 2013</td>
															<td>
																<a href="edit_doctor.html"
																	class="btn btn-primary btn-xs">
																	<i class="fa fa-pencil"></i>
																</a>
																<a class="btn btn-danger btn-xs">
																	<i class="fa fa-trash-o "></i>
																</a>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="tab-pane" id="tab2">
							<div class="row">
								<div class="col-md-2">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc10.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Pooja Patel </div>
													<div class="name-center"> Cardiology </div>
												</div>
												<p>A-103, shyam gokul flats, Mahatma Road <br />Mumbai</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc1.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Rajesh </div>
													<div class="name-center"> General surgery </div>
												</div>
												<p>45, Krishna Tower, Near Bus Stop, Satellite, <br />Mumbai
												</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc2.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Sarah Smith </div>
													<div class="name-center"> Anaesthetics </div>
												</div>
												<p>456, Estern evenue, Courtage area, <br />New York</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc10.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Pooja Patel </div>
													<div class="name-center"> Cardiology </div>
												</div>
												<p>A-103, shyam gokul flats, Mahatma Road <br />Mumbai</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc1.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Rajesh </div>
													<div class="name-center"> General surgery </div>
												</div>
												<p>45, Krishna Tower, Near Bus Stop, Satellite, <br />Mumbai
												</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-2">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc2.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Sarah Smith </div>
													<div class="name-center"> Anaesthetics </div>
												</div>
												<p>456, Estern evenue, Courtage area, <br />New York</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc3.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.John Deo </div>
													<div class="name-center"> Dentist </div>
												</div>
												<p>A-103, shyam gokul flats, Mahatma Road <br />Mumbai</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc4.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Jay Soni </div>
													<div class="name-center"> General Physician </div>
												</div>
												<p>45, Krishna Tower, Near Bus Stop, Satellite, <br />Mumbai
												</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc5.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Jacob Ryan </div>
													<div class="name-center"> Urology </div>
												</div>
												<p>456, Estern evenue, Courtage area, <br />New York</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc6.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Megha Trivedi </div>
													<div class="name-center"> Gynaecology </div>
												</div>
												<p>A-103, shyam gokul flats, Mahatma Road <br />Mumbai</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc1.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Rajesh </div>
													<div class="name-center"> General surgery </div>
												</div>
												<p>45, Krishna Tower, Near Bus Stop, Satellite, <br />Mumbai
												</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc2.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Sarah Smith </div>
													<div class="name-center"> Anaesthetics </div>
												</div>
												<p>456, Estern evenue, Courtage area, <br />New York</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc10.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Pooja Patel </div>
													<div class="name-center"> Cardiology </div>
												</div>
												<p>A-103, shyam gokul flats, Mahatma Road <br />Mumbai</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc1.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.Rajesh </div>
													<div class="name-center"> General surgery </div>
												</div>
												<p>45, Krishna Tower, Near Bus Stop, Satellite, <br />Mumbai
												</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="col-md-4">
									<div class="card">
										<div class="card-body no-padding ">
											<div class="doctor-profile">
												<img src="{{url('assets')}}/img/doc/doc3.jpg" class="doctor-pic" alt="">
												<div class="profile-usertitle">
													<div class="doctor-name">Dr.John Deo </div>
													<div class="name-center"> Dentist </div>
												</div>
												<p>A-103, shyam gokul flats, Mahatma Road <br />Mumbai</p>
												<div>
													<p><i class="fa fa-phone"></i><a
															href="tel:(123)456-7890"> (123)456-7890</a></p>
												</div>
												<div class="profile-userbuttons">
													<a href="doctor_profile.html"
														class="btn btn-circle deepPink-bgcolor btn-sm">Read
														More</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection()