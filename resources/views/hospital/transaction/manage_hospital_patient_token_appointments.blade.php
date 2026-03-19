
<?php error_reporting(0);?>
<!DOCTYPE html>
<html lang="en">
<!-- BEGIN HEAD -->

<head>
	<meta charset="utf-8" />
	<title>{{website_setting()->title}}</title>
	<!-- google font -->
	<link href="{{url('')}}/assets/bundles/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/theme_style.css" rel="stylesheet" id="rt_style_components" type="text/css" />
	<link href="{{url('')}}/assets/css/style.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/responsive.css" rel="stylesheet" type="text/css" />
	<link href="{{url('')}}/assets/css/custom_style.css" rel="stylesheet" type="text/css" />
	<link rel="shortcut icon" href="{{url('')}}/assets/img/favicon.ico" />
</head>
<!-- END HEAD -->

<body class="page-header-fixed sidemenu-closed-hidelogo page-content-white page-md page-full-width header-white white-sidebar-color logo-indigo">
	<div class="page-wrapper">

    <?php error_reporting(0);?>
        <div class="page-content-wrapper">
            <div class="page-content">
                @include('return_response_msessage')
                <div class="row btn_list">
                    <div class="col-md-6">
                    <!-- <a href="{{url('hospital/transaction/manage-'.$type.'-token')}}" class="btn btn-info m-r-20">Back</a> -->
                    <h1 style="text-align:center">Waiting Patient</h1>
                        <div class="card">
                            <div class="card-body ">
                                <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 1000px;">
                                    <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                <!--<th nowrap>Sr No	</th>-->
                                                <th nowrap><h3><strong>ID</strong></h3> </th>
                                                <th nowrap><h3><strong>Department</strong></h3> </th>
                                                <!--<th nowrap>Room No </th>-->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                foreach(@$page_data['pending_results'] as $pending_result) {
                                                    $patient_type = (substr($pending_result->ipid_opid,0,4)=='IPID') ? 'ipd' : 'opd';
                                                    $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($pending_result->ipid_opid,$patient_type);
                                                    if($patient_type=='ipd')
                                                    {
                                                        $serviceCart = get_ipd_service_cart_row_by_order_id($pending_result->cart_order_id);
                                                    }
                                                    else
                                                    {
                                                        if($pending_result->token_for=='DiagnosticPackage')
                                                        {
                                                            $serviceCart = get_opd_package_cart_by_order_id($pending_result->cart_order_id);
                                                        }
                                                        else
                                                        {
                                                            $serviceCart = get_opd_service_cart_row_by_opid($pending_result->cart_order_id);
                                                        }
                                                        
                                                    }
                                                    
                                                    $colorCode = '';
                                                    if($serviceCart->service_head_id==53)
                                                    {
                                                        $colorCode = "#51829B";
                                                    }
                                                    if($serviceCart->service_head_id==57)
                                                    {
                                                        $colorCode = "#87A922";
                                                    }
                                                    if($serviceCart->service_head_id==56)
                                                    {
                                                        $colorCode = "#87A922";
                                                    }
                                                    if($serviceCart->service_head_id==15)
                                                    {
                                                        $colorCode = "#f6995c";
                                                    }
                                                    
                                            ?>
                                            <form method="post" action="{{url('hospital/transaction/assign-'.$type.'-token-apptno')}}">
                                                @csrf
                                            <tr style="background-color:{{$colorCode}}">
                                            <!--<td nowrap>{{++$k}}</td>-->
                                            <td nowrap><span style="color:#fff; font-size:22px"><strong>{{$pending_result->ipid_opid}} 
                                            <!--<br>{{substr($opdConslt['patient_name'],0,15)}}-->
                                            </strong></span></td>
                                            <td nowrap><span style="color:#fff; font-size:22px" ><strong>{{get_service_head($serviceCart->service_head_id)->name}} </strong></span></td>
                                            <!--<td nowrap>{{get_hospital_room_master_by_id($pending_result->room_id)->room_number}}</td>-->
                                            </tr>
                                            </form>
                                            <?php  } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        @if($type=='DiagnosticService')
                        @php
                        $diagnosticRooms = DB::table('hospital_room_masters')->select('id','room_number')->where(['room_for'=>'diagnostic'])->whereIn('status',[1,3])->get();
                        @endphp
                        <h1 style="text-align:center">Room List</h1>
                            <div class="card-body">
                                <div class="page-content-wrapper">
                                    <div class="page-content">
                                        <div class="state-overview" style="margin-top: -34px;">
                                            <div class="row">
                                                @foreach($diagnosticRooms as $diagnosticRoom)
                                                <div class="col-xl-6 col-md-6 col-12">
                                                    <div class="info-box" style="background: rgb(0,125,158);">
                                                        <span class="info-box-number">
                                                            <h2><strong>{{$diagnosticRoom->room_number}}</strong></h2><br>
                                                        </span>
                                                    </div>
                                                    <div class="info-box" style="background: rgb(0,176,80); margin-top:-70px; min-height: 70px;">
                                                        <span class="info-box-number">
                                                            @foreach(@$page_data['results'] as $result) 
                                                                @if($diagnosticRoom->id==$result->room_id)
                                                                @php
                                                                    $patient_details = get_opd_consultations_ipd_consultation_by_id_by_type($result->ipid_opid,'opd');
                                                                @endphp
                                                                <span style="font-size:18px; font-weight: 500;"><strong>{{$result->ipid_opid}}<br>{{substr($patient_details['patient_name'],0,12)}}</strong></span>
                                                                @endif
                                                            @endforeach
                                                        </span>
                                                    </div>
                                                    
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        




                                <!-- <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                                    <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                        <thead>
                                            <tr class="theade_tr_style" style="font-size: 12px;">
                                                @foreach($diagnosticRooms as $diagnosticRoom)
                                                    
                                                <td nowrap align="center" style="width:200px"><br><br><h3></strong>
                                                    {{$diagnosticRoom->room_number}}
                                                    @foreach(@$page_data['results'] as $result) 
                                                        @if($diagnosticRoom->id==$result->room_id)
                                                        <strong><h4>{{$result->ipid_opid}}<br>{{$opdConslt['patient_name']}}</h4></strong>
                                                        @endif
                                                    @endforeach
                                                </storng></h3><br><br></td>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody> -->
                                            <?php 
                                                // foreach(@$page_data['results'] as $result) {
                                                //     $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($result->ipid_opid,'opd');
                                            ?>
                                            <!-- <tr>
                                            <td nowrap>{{++$k}}</td>
                                            <td nowrap>{{$result->ipid_opid}}</td>
                                            <td nowrap>{{$opdConslt['patient_name']}}</td>
                                            <td nowrap>{{get_hospital_room_master_by_id($result->room_id)->room_number}}</td>
                                            <td nowrap>Appt. No. {{$result->assign_no}}</td>
                                            </tr> -->
                                            <?php  //} ?>
                                        <!-- </tbody>
                                    </table>
                                </div> -->
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                <!-- open form here -->
            </div>
        </div>
    </div>
    <script type="text/javascript">

        setInterval(function(){
            location.reload();
        }, 5000);
        
    </script>
</body>

</html>

