@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">{{ucfirst($type)}} Summary Report</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;
                        <a class="parent-item" href="#">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                        <a class="parent-item" href="#">MIS</a>&nbsp;<i class="fa fa-angle-right"></i>
                        <a class="parent-item" href="#">Reports</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">{{ucfirst($type)}} Summary Report</li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <!-- start widget -->
        <?php
            error_reporting(0);
            $userPermission = DB::table('user_role_permissions as urp')->select('rm.route_url')
                              ->join('role_modules as rm','urp.role_module_id','=','rm.id')
                              ->where(['member_id'=>Auth()->User()->id])
                              ->pluck('rm.route_url')->toArray();
            $dasboardSummarys = DB::table('user_role_permissions')->select('role_id')->where(['member_id'=>Auth()->User()->id,'role_module_name'=>'Dashboard'])->get();
            $userDashboard = [];
            foreach($dasboardSummarys as $dasboardSummary)
            {
                $userDashboard[] = $dasboardSummary->role_id;
            }
        ?>



        <div class="page-content-wrapper">
            <div style="height:400px;">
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
            if($type=='tpa' || $type=='all'){
            // if(in_array(12,$userDashboard)){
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
            
            <?php } if($type=='complain' || $type=='all'){//if(in_array(15,$userDashboard)){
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
            if($type=='addmission' || $type=='all'){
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
            if($type=='store' || $type=='all'){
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
            if($type=='pharmacy' || $type=='all'){
                $totalPharmacyBatchs = DB::table('ph_grn_batches')->select('mrp','ptr','loose_qty','expiry_date','unit')->get();
                foreach($totalPharmacyBatchs as $totalPharmacyBatch)
                {
                    if(round($totalPharmacyBatch->loose_qty)>0)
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
                $totalPharmacyDepBatchStocks = DB::table('ph_intra_store_batch_stocks')->select('mrp','ptr','loose_qty','sys_qty','unit')->where('loose_qty','>',0)->get();
                foreach($totalPharmacyDepBatchStocks as $totalPharmacyDepBatchStock)
                {
                    if(round($totalPharmacyDepBatchStock->loose_qty)>0){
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
            if($type=='ml2' || $type=='all'){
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
            if($type=='ml4' || $type=='all'){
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
        <?php 
            if($type=='lab' || $type=='all'){
                $opdLabServiceCart = DB::table('opd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>1])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                $ipdLabServiceCart = DB::table('ipd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>1])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');

                $opdLabCancelledServiceCart = DB::table('opd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>1])
                                    ->where('cancellation_receipt_no','!=',null)
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                $ipdLabCancelledServiceCart = DB::table('ipd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>1])
                                    ->where('cancellation_receipt_no','!=',null)
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');

                $labSampleCollectionServices = DB::table('lab_sample_collection_carts')
                                    ->select('id')
                                    ->where(['patient_type'=>'internal'])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                
                $labSampleVerify = DB::table('lab_sample_verify_carts')
                                    ->select('id')
                                    ->where(['patient_type'=>'internal'])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');

                $labReportServices = DB::table('lab_report_tests')
                                    ->select('id','service_order_id')
                                    // ->where(['status'=>1])
                                    ->groupBy('service_order_id')
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count();
                
                $labReportAuthorizedServices = DB::table('lab_report_authorized_tests')
                                    ->select('id')
                                    // ->where(['status'=>1])
                                    ->groupBy('service_master_code')
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Lab Summary</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Lab Monthly Summary</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($opdLabServiceCart + $ipdLabServiceCart)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Tests Service</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-purpul" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($opdLabCancelledServiceCart + $ipdLabCancelledServiceCart)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Cancelled Service</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($labSampleCollectionServices)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Sample Collection</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-secondary" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($labSampleVerify,2)}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Sample Verify</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($labReportServices,2)}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Lab Report</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($labReportAuthorizedServices)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Report Authorized</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
        <?php 
            if($type=='diagnostic' || $type=='all'){
                $opdDiagnoServiceCart = DB::table('opd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>2])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                $ipdDiagnoServiceCart = DB::table('ipd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>2])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                
                $opdDiagnoCancelledServiceCart = DB::table('opd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>2])
                                    ->where('cancellation_receipt_no','!=',null)
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                $ipdDiagnoCancelledServiceCart = DB::table('ipd_service_carts')
                                    ->select('id')
                                    ->where(['service_type'=>'internal','link_module_id'=>2])
                                    ->where('cancellation_receipt_no','!=',null)
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');

                $diagnoSampleCollectionServices = DB::table('diagnostic_radiology_reception_carts')
                                    ->select('id')
                                    ->where(['patient_type'=>'internal'])
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');

                $diagnoReportServices = DB::table('diagnostic_reporting_carts')
                                    ->select('id')
                                    ->where(['patient_type'=>'internal'])
                                    // ->groupBy('service_id','reporting_id')
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
                $diagnoReportAuthorizationServices = DB::table('diagnostic_reporting_carts')
                                    ->select('id')
                                    ->where(['status'=>1,'patient_type'=>'internal'])
                                    // ->groupBy('service_id','reporting_id')
                                    ->whereBetween('created_at',[$monthFromDate,$monthToDate])
                                    ->count('id');
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Diagnostic Summary</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Diagnostic Monthly Summary</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($opdDiagnoServiceCart + $ipdDiagnoServiceCart)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Tests Services</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($opdDiagnoCancelledServiceCart + $ipdDiagnoCancelledServiceCart)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Cancelled Services</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($diagnoSampleCollectionServices)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">Test Performed</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$diagnoReportAuthorizationServices}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Total Reported</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#" target="blank">
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($diagnoReportServices)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Report Pending</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
        <?php 
            if($type=='approvals' || $type=='all'){
                $ipdPharmacyDiscount = DB::table('hospital_pharmacy_discount_approvals')
                                       ->where(['status'=>0])->count('id');
                $ipdHospitalDiscount = DB::table('hospital_discount_approvals')
                                       ->where(['service_type'=>'IPD','status'=>0])->count('id');
                $opdHospitalDiscount = DB::table('hospital_discount_approvals')
                                       ->where(['service_type'=>'OPD','status'=>0])->count('id');
                $phIntraStoreRequestion = DB::table('ph_intra_store_requisitions')
                                          ->where(['status'=>0])->count('id');
                $storeIndent = DB::table('store_indents')->where(['status'=>0])->count('id');
                $opdRefund = DB::table('opd_refunds')->where(['status'=>0])->count('id');
                $ipdReceiptCancellation = DB::table('hospital_payment_cancellations')->where(['module'=>'IPD','status'=>0])->count('id');


        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Pending Approval Summary</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Pending approvals</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <?php if (in_array("admin/transaction/approval/hospital-pharmacy-discount-approval", $userPermission)){?>
                <a href="{{url('admin/transaction/approval/hospital-pharmacy-discount-approval')}}" target="blank">
                    <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($ipdPharmacyDiscount)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > IPD Pharmacy</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <?php if (in_array("admin/transaction/approval/discount-level-one", $userPermission)){?>
                <a href="{{url('admin/transaction/approval/discount-level-one')}}" target="blank">
                    <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($ipdHospitalDiscount)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > IPD Hospital</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-12 col-sm-4">
                <?php if (in_array("admin/transaction/approval/discount-level-one", $userPermission)){?>
                <a href="{{url('admin/transaction/approval/discount-level-one')}}" target="blank">
                    <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-orange">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($opdHospitalDiscount)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;">OPD Hospital</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <?php if (in_array("pharmacy/transaction/intra-store/approval-requisition", $userPermission)){?>
                <a href="{{url('pharmacy/transaction/intra-store/approval-requisition')}}" target="blank">
                <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-red" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{$phIntraStoreRequestion}}</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Pharmacy Indent</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <?php if (in_array("store/transaction/intra-store/indent-approval", $userPermission)){?>
                <a href="{{url('store/transaction/intra-store/indent-approval')}}" target="blank">
                <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($storeIndent)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> Store Indent</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <?php if (in_array("admin/transaction/approval/refund-approval", $userPermission)){?>
                <a href="{{url('admin/transaction/approval/refund-approval')}}" target="blank">
                <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($opdRefund)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> OPD Refund</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-2 col-xs-6 col-sm-4">
                <?php if (in_array("admin/transaction/cancellation/hospital-payment-cancellation", $userPermission)){?>
                <a href="{{url('admin/transaction/cancellation/hospital-payment-cancellation')}}" target="blank">
                <?php }else{?>
                <a href="#">
                <?php }?>
                    <div class="card bg-success" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($ipdReceiptCancellation)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;"> IPD Receipt</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
        <?php 
            if($type=='nursingCareXXX'){
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Nursing Care Dashboard</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Nursing Care Current Day</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_24_hours'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Total Request</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_1_hour'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last One Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_2_hours'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Two Hours</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_4_hours'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Four Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_8_hours'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Eight Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_12_hours'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Twelve Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']['last_24_hours'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Twenty Four Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
        </div>
        <?php } ?>
        <?php 
            if($type=='PharmacyIssue'){
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Pharmacy Issue Care Dashboard</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Pharmacy Issue Current Day</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->total_pending)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Total Request</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->zero_to_1_hour)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last One Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->one_to_2_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Two Hours</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->two_to_4_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Four Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->four_to_8_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Eight Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->eight_to_12_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Twelve Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('mrd/reports/admission/nursing-care-pharmacy')}}">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->twelve_plus_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Twenty Four Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
        </div>
        <?php } ?>
        <?php 
            if($type=='issueToPatient'){
        ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Issue to Patient Dashboard</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Issue to Patient Current Day</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->total_pending)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Total Request</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->zero_to_1_hour)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last One Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->one_to_2_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Two Hours</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->two_to_4_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Four Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->four_to_8_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Eight Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->eight_to_12_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Twelve Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="{{url('mrd/reports/admission/nursing-care-pharmacy')}}">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['nursing']->twelve_plus_hours)}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Last Twenty Four Hour</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            
        </div>
        <?php } ?>
        <?php if($type=='incentive'){ ?>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel">
                            <header><strong>Incentive Dashboard</strong>  </header>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><strong>Incentive Total Summary</strong></p>
        <div class="row">
            <div class="col-md-2 col-xs-6 col-sm-4">
                <a href="#">
                    <div class="card bg-blue" style="background-color:#a979d1;">
                        <div class="card-body">
                            <div class="col">
                                <h4 class="fw-bold mb-0" style="color:#fff">{{number_format($page_data['incentive'])}}.00</h4>
                                <span class="fw-bold mb-0 col-white" style="font-size:12px;" > Total Request</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <?php } ?>
</div>
@endsection()