@extends('layouts/app')

@section('body_container')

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
        @include('return_response_msessage')
        <!-- start widget -->
        <div class="state-overview">
            <div class="row">
                <?php 
                $user_id = Auth()->User()->id;
                $box_color_code = array(
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success'
                );
               
                $i=0; $j=0;
                $roles = DB::table('roles as r')
                         ->select('r.id','r.role_image','r.name')
                         ->leftJoin('user_role_permissions as urp','r.id','urp.role_id')
                         ->groupBy('r.id')
                         ->where('urp.member_id','=',$user_id)
                         ->where('r.status','=',1)->get();
                    foreach($roles as $role){
                        $role_management = [];//DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_id'=>$role->id])->first();
                        if(true){
                            $i++;
                ?>
                <div class="col-xl-1 col-md-4 col-4">
                    <form action="{{url('manage-role')}}" method="post">
                    @csrf
                        <input type="hidden" value='{{$role->id}}' name="role_id">
                        <button type="submit" class="" style="border:none;line-height: normal;box-shadow: none; background-color: #f1f4f7;">
                            <div class="info-box {{$box_color_code[2]}}" style="box-shadow: none; min-height: 110px !important; height:3px; background-color:#007d9e;">
                                <!-- <span class="info-box-icon push-bottom"><i class="material-icons">group</i></span> -->
                                <img src="{{url('assets/img/admin/'.$role->role_image)}}" class="dashboard_images">
                                <div class="">
                                    <span class="info-box-text" style="color:white; font-size:12px">
                                    <br>
                                        <strong>{{$role->name}} </strong>
                                        <?php //if($i==5){$j=0; }?> 
                                    </span>
                                   
                                    <!-- <div class="progress">
                                        <div class="progress-bar" style="width: 100%; margin-left:10px;"></div>
                                    </div> -->
                                    <span class="info-box-number">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php //echo strtoupper(website_setting()->assets);?></span>
                                </div>
                            </div>
                        </button>
                    </form>
                </div>
                <?php } }?>
                <!-- /.col -->
            </div>
        </div>
        </div>
        <?php
            $dasboardSummarys = [];//DB::table('user_role_permissions')->select('role_id')->where(['member_id'=>Auth()->User()->id,'role_module_name'=>'Dashboard'])->get();
            $userDashboard = [];
            foreach($dasboardSummarys as $dasboardSummary)
            {
                $userDashboard[] = '';//$dasboardSummary->role_id;
            }
        ?>



        <div class="page-content-wrapper">
            <div class="page-content">
        <!-- mediclaim summary goes here -->
        <?php 
            $monthFromDate = date("Y-m-d 00:00:00", strtotime(date("Y-m-1")));
            $monthToDate = date("Y-m-d 23:59:59", strtotime(date("Y-m-31")));
            
            $monthDischargeFromDate = strtotime(date("1-m-Y").' 00:00:00');
            $monthDischargeToDate = strtotime(date("31-m-Y").' 00:00:00');
            
            
            $todayFromDate = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
            $todayToDate = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
            
            $todayDischargeFromDate = strtotime(date("d-m-Y").' 00:00:00');
            $todayDischargeToDate = strtotime(date("d-m-Y").' 23:59:59');
            error_reporting(0); 
            if(in_array(12,$userDashboard)){
            ########## monthly summary code start here ##########
            $monthlyAddmittedPatient = DB::table('ipd_consultations')
                                        ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
                                        ->where(['consultation_type'=>'internal'])
                                        ->whereIn('tpa_masters.type',[1,7,8])
                                        // ->where('tpa_masters.mediclaim_status','=','false')
                                        ->whereBetween('ipd_consultations.created_at',[$monthFromDate,$monthToDate])
                                        ->count('ipd_consultations.id');
            $monthlyDischargedPatient = DB::table('ipd_consultations')
                                        ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
                                        ->whereIn('tpa_masters.type',[1,7,8])
                                        // ->where('tpa_masters.mediclaim_status','=','false')
                                        ->where(['ipd_consultations.status'=>3,'ipd_consultations.consultation_type'=>'internal'])
                                        ->whereBetween('ipd_consultations.update_timestamp',[$monthDischargeFromDate,$monthDischargeToDate])
                                        ->count('ipd_consultations.id');
            $monthlyFileSubmissions = DB::table('mediclaim_file_submission_carts')->where(['status'=>1])->whereBetween('created_at',[$monthFromDate,$monthToDate])->get();
            $monthlyTpaTrackers = DB::table('mediclaim_tpa_trackers')->select('id','tracker_no')->where(['cancel_status'=>0,'final_submit'=>'final_submit'])
                                    // ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->get();
            $monthlyPendingFiles = 0;
            foreach($monthlyTpaTrackers as $monthlyTpaTracker)
            {
                $monthlyFileSubmited = DB::table('mediclaim_file_submission_carts')->select('id')->where(['tracker_id'=>$monthlyTpaTracker->id])->first();
                if($monthlyFileSubmited)
                {
                    
                }
                else
                {
                    $monthlyPendingFiles++;
                }
            }
            $monthlyIpdPatients = DB::table('ipd_consultations as ic')
                                    ->select('ic.id','ip_id','member_code')
                                    ->join('tpa_masters as tm','ic.company_id','tm.id')
                                    ->whereIn('tm.type',[1,7,8])
                                    // ->where('tm.mediclaim_status','=','false')
                                    ->where(['consultation_type'=>'internal','ic.status'=>3])
                                    ->whereBetween('ic.update_timestamp',[$monthDischargeFromDate,$monthDischargeToDate])
                                    ->get();
                                    // dd($monthlyIpdPatients);
            $monthlyPatientBillAmount=0; $monthlyPatientReceiveAmt=0;
            foreach($monthlyIpdPatients as $monthlyIpdPatient)
            {
                $monthlyIpdTrxn = get_ipd_current_ipd_bill_amount_by_ipid_uhid($monthlyIpdPatient->ip_id,$monthlyIpdPatient->member_code);
                $monthlyIpdPatientBillAmount += $monthlyIpdTrxn['totalHospitalServiceCharge'] + $monthlyIpdTrxn['totalPharmacyCharge'];
                $monthlyIpdPatientReceiveAmt += $monthlyIpdTrxn['totalPaidAmount'];
            }
            ########## monthly summary code end here ##########
            ########## today summary records start here ##########
           
            
            $todayAddmittedPatient = DB::table('ipd_consultations')
                                        ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
                                        ->where(['consultation_type'=>'internal'])
                                        ->whereIn('tpa_masters.type',[1,7,8])
                                        // ->where('tpa_masters.mediclaim_status','=','false')
                                        ->whereBetween('ipd_consultations.created_at',[$todayFromDate,$todayToDate])
                                        ->count('ipd_consultations.id');
                                        
            $todayDischargedPatient = DB::table('ipd_consultations')
                                        ->join('tpa_masters','ipd_consultations.company_id','tpa_masters.id')
                                        ->whereIn('tpa_masters.type',[1,7,8])
                                        // ->where('tpa_masters.mediclaim_status','=','false')
                                        ->where(['ipd_consultations.status'=>3,'ipd_consultations.consultation_type'=>'internal'])
                                        ->whereBetween('update_timestamp',[$todayDischargeFromDate,$todayDischargeToDate])
                                        ->count('ipd_consultations.id');
            $todayFileSubmissions = DB::table('mediclaim_file_submission_carts')->where(['status'=>1])->whereBetween('created_at',[$todayFromDate,$todayToDate])->count('id');
            $todayTpaTrackers = DB::table('mediclaim_tpa_trackers')->select('id','tracker_no')->where(['cancel_status'=>0])->whereBetween('created_at',[$todayFromDate,$todayToDate])->get();
            $todayPendingFiles = 0;
            foreach($todayTpaTrackers as $todayTpaTracker)
            {
                $fileSubmited = DB::table('mediclaim_file_submission_carts')->select('id')->where(['tracker_id'=>$todayTpaTracker->id])->first();
                if($fileSubmited)
                {
                    
                }
                else
                {
                    $todayPendingFiles++;
                }
            }
            $todayIpdPatients = DB::table('ipd_consultations as ic')
                                ->select('ic.id','ip_id','member_code')
                                ->join('tpa_masters as tm','ic.company_id','tm.id')
                                ->whereIn('tm.type',[1,7,8])
                                // ->where('tm.mediclaim_status','=','false')
                                ->where(['consultation_type'=>'internal'])
                                ->whereBetween('update_timestamp',[$todayDischargeFromDate,$todayDischargeToDate])
                                ->get();
            $todayPatientBillAmount=0; $todayPatientReceiveAmt=0;
            foreach($todayIpdPatients as $todayIpdPatient)
            {
                $todayIpdTrxn = get_ipd_current_ipd_bill_by_ipid_uhid($todayIpdPatient->ip_id,$todayIpdPatient->member_code);
                // $todayIpdPatientBillAmount += $todayIpdTrxn['totalHospitalChargeAfterDiscount'] + $todayIpdTrxn['totalPharmacyChargeAfterDiscount'] + $todayIpdTrxn['totalPackageChargeAfterDiscount'];
                $todayIpdPatientBillAmount += $todayIpdTrxn['totalHospitalServiceCharge'] + $todayIpdTrxn['totalPharmacyCharge'];
                $todayIpdPatientReceiveAmt += $todayIpdTrxn['totalPaidAmount'];
            }
            ########## monthly summary code end here ##########
            
            
            ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel">
                                <header><strong>TPA Dashboard</strong>  </header>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p><strong>TPA Monthly Summary ({{date("1-m-Y")}} To {{date("d-m-Y")}})</strong></p>
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <a href="{{url('mediclaim/reports/tpa-addmission/monthly')}}" target="blank">
                        <div class="card bg-blue" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$monthlyAddmittedPatient}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;" >TPA Admissions</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <a href="{{url('mediclaim/reports/tpa-discharge/monthly')}}" target="blank">
                        <div class="card bg-orange" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$monthlyDischargedPatient}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">TPA Discharge</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/file-submission-report/monthly')}}" target="blank">
                        <div class="card bg-purple" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{count($monthlyFileSubmissions)}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">File Submissions</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/pending-file-submission')}}" target="blank">
                        <div class="card bg-success" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$monthlyPendingFiles}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Pending Files</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/tpa-bill-amount/monthly')}}" target="blank">
                        <div class="card bg-yellow" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($monthlyIpdPatientBillAmount)}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Patient Bill Amount</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- <div class="col-md-2 col-xs-12 col-sm-4">
                    <div class="card" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{round($monthlyIpdPatientReceiveAmt)}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Patient Paid Amt.</span>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            <p><strong>TPA Daily Summary Report ({{date("d-m-Y")}})</strong></p>
            <div class="row">
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/tpa-addmission/daily')}}" target="blank">
                        <div class="card bg-blue" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayAddmittedPatient}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">TPA Admissions</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/tpa-discharge/daily')}}" target="blank">
                        <div class="card bg-orange" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayDischargedPatient}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">TPA Discharge</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/file-submission-report/daily')}}" target="blank">
                        <div class="card bg-purple" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayFileSubmissions}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">File Submissions</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$monthlyPendingFiles}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Pending Files</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('mediclaim/reports/tpa-bill-amount/daily')}}" target="blank">
                        <div class="card bg-yellow" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($todayIpdPatientBillAmount)}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Patient Bill Amount</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- <div class="col-md-2 col-xs-12 col-sm-4">
                    <div class="card" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{round($todayIpdPatientReceiveAmt)}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Patient Paid Amt.</span>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
            
            <?php } if(in_array(15,$userDashboard)){
            #####################  complain summary start here ####################
            ##### get all complain data
            $totalComplain=0;$totalPendingComplain=0;$totalUnresolveComplain=0;$totalTemporaryComplain=0;$totalPermanentComplain=0;
            $allComplains = DB::table('complain_tickets')->select('id','status')->get();
            foreach($allComplains as $allComplain)
            {
                $totalComplain++;
                if($allComplain->status==0)
                {
                    $totalPendingComplain++;
                }
                if($allComplain->status==0 || $allComplain->status==1)
                {
                    $totalUnresolveComplain++;
                }
                if($allComplain->status==2)
                {
                    $totalTemporaryComplain++;
                }
                if($allComplain->status==3 || $allComplain->status==4)
                {
                    $totalPermanentComplain++;
                }
                
            }
            ##### get current complain data
            $todayComplain=0;$todayPendingComplain=0;$todayUnresolveComplain=0; $todayTemporaryComplain=0;$todayPermanentComplain=0;
            $currentDayComplains = DB::table('complain_tickets')->select('id','status')->whereBetween('created_at',[$todayFromDate,$todayToDate])->get();
            foreach($currentDayComplains as $currentDayComplain)
            {
                $todayComplain++;
                if($currentDayComplain->status==0)
                {
                    $todayPendingComplain++;
                }
                if($currentDayComplain->status==0 || $currentDayComplain->status==1)
                {
                    $todayUnresolveComplain++;
                }
                if($currentDayComplain->status==2)
                {
                    $todayTemporaryComplain++;
                }
                if($currentDayComplain->status==3 || $currentDayComplain->status==4)
                {
                    $todayPermanentComplain++;
                }
                
            }
            ####################  complain summary close here ##################
        ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="panel">
                                <header><strong>Maintenance Dashboard</strong>  </header>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <p><strong>All Complain Summary</strong></p>
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/all/monthly')}}" target="blank">
                        <div class="card bg-blue" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$totalComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Complains</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <!--<div class="col-md-2 col-xs-6 col-sm-4">-->
                <!--    <div class="card" style="background-color:#a979d1;">-->
                <!--        <div class="card-body">-->
                <!--            <div class="col">-->
                <!--                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalPendingComplain}}</h4>-->
                <!--                <span class="fw-bold mb-0 col-white" style="font-size:12px;" >All Pending</span>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/Unresolved/monthly')}}" target="blank">
                        <div class="card bg-red" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$totalUnresolveComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Unresolved</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/Temporaily/monthly')}}" target="blank">
                        <div class="card bg-orange" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$totalTemporaryComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Temporaily Resolved</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/Permanently/monthly')}}" target="blank">
                        <div class="card bg-success" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$totalPermanentComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Permanently Resolved</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <p><strong>Daily Complain Summary {{date("d-m-Y")}}</strong></p>
            <div class="row">
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/all/today')}}" target="blank">
                        <div class="card bg-blue" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;" >Complains</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <!--<div class="col-md-2 col-xs-6 col-sm-4">-->
                <!--    <div class="card" style="background-color:#a979d1;">-->
                <!--        <div class="card-body">-->
                <!--            <div class="col">-->
                <!--                <h4 class="fw-bold mb-0" style="color:#fff">{{$todayPendingComplain}}</h4>-->
                <!--                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Pending Complains</span>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="col-md-2 col-xs-6 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/Unresolved/today')}}" target="blank">
                        <div class="card bg-red" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayUnresolveComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Unresolved</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/Temporaily/today')}}" target="blank">
                        <div class="card bg-orange" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayTemporaryComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Temporaily Resolved</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-2 col-xs-12 col-sm-4">
                    <a href="{{url('complain/reports/complain-summary/Permanently/today')}}" target="blank">
                        <div class="card bg-success" style="background-color:#a979d1;">
                            <div class="card-body">
                                <div class="col">
                                    <h4 class="fw-bold mb-0" style="color:#fff">{{$todayPermanentComplain}}</h4>
                                    <span class="fw-bold mb-0 col-white" style="font-size:12px;">Permanently Resolved</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php }?>
        <!-- ######################## other dashboard summary ############################## -->


        <?php 
            if($name=='addmission'){
                $totalOpdPatientTillDate = DB::table('opd_consultations')
                                        ->select('id')
                                        ->where(['consultation_type'=>'internal'])
                                        ->whereBetween('opd_consultations.created_at',[$monthFromDate,$monthToDate])
                                        ->count('opd_consultations.id');
                $totalIpdPatientTillDate = DB::table('ipd_consultations')
                                        ->select('id')
                                        ->where(['consultation_type'=>'internal'])
                                        ->whereBetween('ipd_consultations.created_at',[$monthFromDate,$monthToDate])
                                        ->count('ipd_consultations.id');
                $totalOtReqBookingTillDate = DB::table('ot_request_ot_bookings')
                                        ->select('id')
                                        ->where(['request_booking_type'=>'internal'])
                                        ->whereBetween('ot_request_ot_bookings.created_at',[$monthFromDate,$monthToDate])
                                        ->count('ot_request_ot_bookings.id');
            
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Total Addmission Till Date</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Total Addmission Till Date</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('opd/report/opd-patient-report')}}" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalOpdPatientTillDate}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > OPD</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('ipd/reports/daily-admission-report')}}" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalIpdPatientTillDate}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> IPD</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('ot/report/ot-booking-report')}}" target="blank">
                    <div class="card bg-orange" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalOtReqBookingTillDate}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">OT</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
       
        <?php } ?>
        <?php 
            if($name=='store'){
                $totalStoreBatchStocks = DB::table('store_grn_batches as sgb')
                                         ->select('sgb.id as sgb_id','total_quantity','ptr_amt','tax_amt','item_unit_name','batch_no','model_no')
                                         ->orderBy('sgb.item_name','ASC')->get();
                $total_store_batch_net_ptr_with_tax = 0;
                foreach($totalStoreBatchStocks as $totalStoreBatchStock)
                {
                    if($totalStoreBatchStock->total_quantity>0){ 
                        $net_ptr = $totalStoreBatchStock->total_quantity*$totalStoreBatchStock->ptr_amt;
                        $total_store_batch_net_ptr += $totalStoreBatchStock->total_quantity*$totalStoreBatchStock->ptr_amt;
                        $total_store_batch_net_tax += ($net_ptr*$totalStoreBatchStock->tax_amt)/100;
                    }
                }
                
                $totalStoreDepartmentBatchStocks = DB::table('store_grn_department_batches as sgdb')
                                        ->select('sgdb.id as sgdb_id','total_quantity','ptr_amt','tax_amt','item_unit_name','batch_no','model_no','department_name')
                                        ->get();
                foreach($totalStoreDepartmentBatchStocks as $totalStoreDepartmentBatchStock)
                {
                    $totalStoreDepartmentQuantity += $totalStoreDepartmentBatchStock->total_quantity;
                    $totalStoreDepartmentPtrAmt += $totalStoreDepartmentBatchStock->ptr_amt;
                    $totalStoreDepartmentnetPtrAmt += $totalStoreDepartmentBatchStock->total_quantity * $totalStoreDepartmentBatchStock->ptr_amt;
                }
                $storeGrnCarts = DB::table('store_direct_grn_purchase_carts')
                                ->select('rquired_qty','ptr_amt','ptr_total_amt','ptr_tax_amt','tax_amt')
                                ->whereIn('cancellation_status',[0,1])
                                ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                ->get();
                foreach($storeGrnCarts as $storeGrnCart)
                {
                    $total_grn_cart_qty += $storeGrnCart->rquired_qty;
                    $total_grn_cart_ptr_amt += $storeGrnCart->ptr_amt;
                    $total_grn_cart_net_ptr_amt += $storeGrnCart->ptr_total_amt;
                    $total_grn_cart_tax_amount += $storeGrnCart->ptr_tax_amt;
                    $total_grn_cart_tax_percent += $storeGrnCart->tax_amt;
                }
                $storeDepartmentConsumptions = DB::table('store_department_consumptions as sdc')
                                        ->select('depatment_name','consumption_qty','sdc.created_at as sdc_created_at','sdc.created_by_name as sdc_created_by_name','sdc.item_name as sdc_item_name','tax_amt','sgb.ptr_amt as sgb_ptr_amt','sgb.batch_no as sgb_batch_no')
                                        ->leftJoin('store_grn_batches as sgb','sdc.batch_no','sgb.batch_no')
                                        ->whereBetween('sdc.created_at',[$monthFromDate,$monthToDate])
                                        ->get();
                foreach($storeDepartmentConsumptions as $storeDepartmentConsumption)
                {
                    $consumption_net_ptr_amt = $storeDepartmentConsumption->sgb_ptr_amt * $storeDepartmentConsumption->consumption_qty;
                    $consumption_tax_amount = ($consumption_net_ptr_amt * $storeDepartmentConsumption->tax_amt)/100;
                    
                    $total_ptr_with_consump_amt += ($consumption_net_ptr_amt + $consumption_tax_amount);
                }
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Store Stock</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Store Stock</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('store/report/store/store-current-stock-rpt')}}" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($total_store_batch_net_ptr + $total_store_batch_net_tax)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Central Store</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('store/report/intra-store/department-curr-stock-rpt')}}" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($totalStoreDepartmentnetPtrAmt)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Intra Store</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('store/report/store/grn-report')}}" target="blank">
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($total_grn_cart_net_ptr_amt + $total_grn_cart_tax_amount)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Purchase Till Date</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('store/report/intra-store/consumption-report')}}" target="blank">
                    <div class="card bg-purple">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($total_ptr_with_consump_amt)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Consumption Till Date	</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-success">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">0</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Indent Pipeline</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
       
        <?php } ?>
        <?php 
            if($name=='pharmacy'){
                $totalPharmacyBatchs = DB::table('ph_grn_batches')->select('mrp','ptr','loose_qty','expiry_date','unit')->get();
                foreach($totalPharmacyBatchs as $totalPharmacyBatch)
                {
                    if($totalPharmacyBatch->loose_qty>0)
                    {
                        $totalMrp += $totalPharmacyBatch->mrp;
                        $totalPtr += $totalPharmacyBatch->ptr;
                        $totalLooseQty += $totalPharmacyBatch->loose_qty;
                        $pharmacyPackQty = $totalPharmacyBatch->loose_qty / $totalPharmacyBatch->unit;
                        $parmacyMrpLoose = $pharmacyPackQty * $totalPharmacyBatch->mrp;
                        $parmacyPtrLoose = $pharmacyPackQty * $totalPharmacyBatch->ptr;
                        $totalPharmacyMrpLoose += $parmacyMrpLoose;
                        $totalPharmacyPtrLoose += $parmacyPtrLoose;
                    }   
                }
                $totalPharmacyDepBatchStocks = DB::table('ph_intra_store_batch_stocks')->select('mrp','ptr','loose_qty','sys_qty','unit')->get();
                foreach($totalPharmacyDepBatchStocks as $totalPharmacyDepBatchStock)
                {
                    if($totalPharmacyDepBatchStock->loose_qty>0){
                        $pharmacy_department_loose_ptr = ($totalPharmacyDepBatchStock->ptr/$totalPharmacyDepBatchStock->unit)*$totalPharmacyDepBatchStock->loose_qty;
                        $totalPharmacyDepartmentLoosePtr += $pharmacy_department_loose_ptr; 
                    }
                }
                $totalPharamcyPurchaseTillDates = DB::table('ph_grn_purchase_carts')
                                        ->select('item_ptr','item_grn_qty','item_ptr','item_amount','discount_amount','item_cgst')
                                        ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                        ->get();
                foreach($totalPharamcyPurchaseTillDates as $totalPharamcyPurchaseTillDate)
                {
                    $pharmacy_purchase_base_price = $totalPharamcyPurchaseTillDate->item_ptr * $totalPharamcyPurchaseTillDate->item_grn_qty;
                    $pharmacy_purchase_ptr += $totalPharamcyPurchaseTillDate->item_ptr;
                    $pharmacy_purchase_total += $totalPharamcyPurchaseTillDate->item_amount;
                    $pharmacy_purchase_discount += $totalPharamcyPurchaseTillDate->discount_amount;
                    $pharmacy_purchase_tax_amt += $totalPharamcyPurchaseTillDate->item_amount;
                    $pharmacy_purchase_cgst_amt += $pharmacy_purchase_base_price * $totalPharamcyPurchaseTillDate->item_cgst /100;
                }
                $totalPharmacyConsAdjstTillDate = DB::table('ph_consumption_adjustments')
                                        ->select('adjustment_qty')
                                        ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                        ->sum('adjustment_qty');
                $totalPharmacyPipeLine = DB::table('ph_intra_store_request_against_issues')
                                        ->select('id')
                                        ->where(['status'=>0])
                                        ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                        ->count('id');
                                        
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Pharmacy Stock</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Pharmacy Stock</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('pharmacy/report/sale-report/pharmacy-live-stock')}}" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format(@$totalPharmacyPtrLoose)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Central Store</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('pharmacy/report/intra-store/intra-store-current-stock')}}" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($totalPharmacyDepartmentLoosePtr)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Intra Store</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('pharmacy/report/purchase-report')}}" target="blank">
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($pharmacy_purchase_total)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Purchase Till Date</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/Temporaily/monthly')}}" target="blank">
                    <div class="card bg-purple">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalPharmacyConsAdjstTillDate}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Consumption Till Date	</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('pharmacy/report/general-report/pharmacy-issue-pipe-line')}}" target="blank">
                    <div class="card bg-success">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalPharmacyPipeLine}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Indent Pipeline</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
        <?php 
            if($name=='mbl2'){
                $totalIpdPatientTillDates = DB::table('ipd_consultations')
                                        ->select('id','ip_id','member_code')
                                        ->where(['consultation_type'=>'internal'])
                                        ->whereBetween('ipd_consultations.created_at',[$monthFromDate,$monthToDate])
                                        ->get();
                $monthlyIpdPatientBillAmount = 0;
                foreach($totalIpdPatientTillDates as $totalIpdPatientTillDate)
                {
                    $monthlyIpdTrxn = get_ipd_current_ipd_bill_amount_by_ipid_uhid($totalIpdPatientTillDate->ip_id,$totalIpdPatientTillDate->member_code);
                    $monthlyIpdPatientBillAmount += $monthlyIpdTrxn['totalHospitalServiceCharge'] + $monthlyIpdTrxn['totalPharmacyCharge'];
                }

                $totalMarketingLevelSecond = DB::table('marketing_opd_ipd_referral_commissions')
                                        ->select('id')
                                        ->where(['level_two_status'=>'accept'])
                                        ->whereBetween('level_two_time_stamp',[$monthDischargeFromDate,$monthDischargeToDate])
                                        ->count('id');
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Marketing Business Level Second</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Marketing Business Level Second</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/all/monthly')}}" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{count($totalIpdPatientTillDates)}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Total Addmission</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/Unresolved/monthly')}}" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalMarketingLevelSecond}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Total Referals</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/Temporaily/monthly')}}" target="blank">
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$monthlyIpdPatientBillAmount}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Total Business</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
        <?php 
            if($name=='mbl4'){
                $totalIpdPatientTillDates = DB::table('ipd_consultations')
                                        ->select('id','ip_id','member_code')
                                        ->where(['consultation_type'=>'internal'])
                                        ->whereBetween('ipd_consultations.created_at',[$monthFromDate,$monthToDate])
                                        ->get();
                $monthlyIpdPatientBillAmount = 0;
                foreach($totalIpdPatientTillDates as $totalIpdPatientTillDate)
                {
                    $monthlyIpdTrxn = get_ipd_current_ipd_bill_amount_by_ipid_uhid($totalIpdPatientTillDate->ip_id,$totalIpdPatientTillDate->member_code);
                    $monthlyIpdPatientBillAmount += $monthlyIpdTrxn['totalHospitalServiceCharge'] + $monthlyIpdTrxn['totalPharmacyCharge'];
                }

                $totalMarketingLevelFour = DB::table('marketing_opd_ipd_referral_commissions')
                                        ->select('id')
                                        ->where(['level_four_status'=>'accept'])
                                        ->whereBetween('level_four_time_stamp',[$monthDischargeFromDate,$monthDischargeToDate])
                                        ->count('id');
                $totalAccountDistribution = DB::table('account_referral_doctor_payment_carts')->whereBetween('created_at',[$monthFromDate,$monthToDate])->sum('total_commission_amt');
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Marketing Business Level Four</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Marketing Business Level Four</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/all/monthly')}}" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{count($totalIpdPatientTillDates)}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Total Addmission</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/Temporaily/monthly')}}" target="blank">
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($monthlyIpdPatientBillAmount)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Total Business</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/Unresolved/monthly')}}" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$totalMarketingLevelFour}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Total Incentive Issue</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('complain/reports/complain-summary/Unresolved/monthly')}}" target="blank">
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($totalAccountDistribution)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Total Distribution</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
</div>
@endsection()