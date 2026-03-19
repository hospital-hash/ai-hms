<?php

namespace App\Http\Controllers\OT;
use App\Http\Controllers\OT\OTMasterController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OPD\OPD_Consultation;
use App\Models\User;
use App\Models\OT\{
    Ot_master,
    Ot_service,
    Ot_equipment,
    Ot_charge_master,
    Ot_charge_master_cart,
    Ot_service_charge_session_cart,
    Ot_request_ot_booking, 
    Ot_request_ot_surgery_type,
    Ot_charge_post,
    Ot_charge_post_cart,
    OtBirthType,
    OtDeliveryType,
    OtRequestOtBookingOtType,
    OtChargeGrade,
    OtChargeType,
};
use App\Models\IPD\{
    IpdTpaPacakageCart,
    IPD_Consultation
};
use DB;
use Session;
error_reporting(0);

class TransactionController extends OTMasterController
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
    }

    function request_ot_booking(Request $request,$packageId="")
    {
        $page_data = get_current_page_data();
        $results = [];
        $results['user'] = User::where('status',1)->orderBy('id','DESC')->get();
        $results['doctor'] = DB::table('members')->where('status',1)->get();
        $results['equipment'] = Ot_equipment::where('status',1)->get();
        $results['ot_master'] = Ot_master::where('status',1)->get();
        $results['deliveryType'] = OtDeliveryType::where('status',1)->get();
        $results['birthTypes'] = OtBirthType::where('status',1)->get();
        $results['genders'] = DB::table('genders')->where('status',1)->get();
        $results['otTypes'] = OtRequestOtBookingOtType::where(['status'=>2])->get();
        $results['surgeryTypes'] = Ot_request_ot_surgery_type::where(['status'=>2])->get();
        $results['ipdPackages'] = IpdTpaPacakageCart::with('ipdConsultationByIpid')
                                  ->whereHas('ipdConsultationByIpid', function ($query) {
                                    $query->where(['patient_type'=>1,'consultation_type'=>Auth()->User()->user_type,'package_status'=>'package'])
                                          ->where('status', '!=', 3);
                                  })
                                  ->where(['status'=>1])
                                  ->limit(200)->get();

        if($post_data = $request->post())
        {
            dd();
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $results['ot_req_booking'] = Ot_request_ot_booking::whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
        }
        else
        {
            $results['ipdPackage'] = IpdTpaPacakageCart::with('ipdConsultationByIpid')->where(['status'=>1,'id'=>$packageId])->first();
            $results['ot_req_booking'] = Ot_request_ot_booking::where(['booking_type'=>0,'status'=>1])->get();
        }
        
        return view('ot/request_ot_booking',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
    }

    function reset_request_ot_booking(Request $request)
    {
        $request->session()->forget(['anesthesia_data','anesthesist_doctor_code_data','equipment_id_data','asistant_surgeon_doctor_code_data','surub_nurse_user_id_data','circulatory_user_id_data','technical_user_id_data']);
        return redirect('ot/transaction/request-ot-booking');
    }

    function store_demo_request_surgery(Request $request)
    {
        $postData = $request->all();
        $ins = new Ot_request_ot_surgery_type;
        $ins->service_head_id = $postData['service_head_id'];
        $ins->service_head_name = get_service_head($postData['service_head_id'])->name;
        $ins->service_master_id = $postData['service_master_id'];
        $ins->service_master_name = get_service_master_code($postData['service_master_id'])->service_name;
        $ins->surgen_doctor_code = $postData['surgon_doctor_code'];
        $ins->surgen_doctor_name = @get_member_by_code($postData['surgon_doctor_code'])->first_name.' '.get_member_by_code($postData['surgon_doctor_code'])->middle_name.' '.get_member_by_code($postData['surgon_doctor_code'])->last_name;
        $ins->timestamps = time();
        $ins->center_code = Auth()->User()->center_code;
        $ins->created_by_id = Auth()->User()->id;
        $ins->created_by_name = Auth()->User()->name;
        $ins->save();
        if($ins==true)
        {
            echo "Data Inserted Successfully";
        }
        else
        {
            echo "Data Not Inserted Successfully";
        }
    }

    function store_ot_booking_ot_types(Request $request)
    {
        $postData = $request->all();
        $ins = new OtRequestOtBookingOtType;
        $ins->weight = $postData['baby_weight'];
        $ins->birth_date = $postData['birth_date'];
        $ins->birth_time = $postData['birth_time'];
        $ins->gender_id = $postData['baby_gender'];
        $ins->gender_name = get_gender_by_id($postData['baby_gender'])->name;
        $ins->delivery_type_id = $postData['delivery_type'];
        $ins->delivery_type_name = get_ot_delivery_types_by_id($postData['delivery_type'])->name;
        $ins->birth_type_id = $postData['birth_type'];
        $ins->birth_type_name = get_ot_birth_types_by_id($postData['birth_type'])->name;
        $ins->timestamp = time();
        $ins->center_code = Auth()->User()->center_code;
        $ins->created_by_id = Auth()->User()->id;
        $ins->created_by_name = Auth()->User()->name;
        $ins->save();
        if($ins==true)
        {
            echo "Data Inserted Successfully";
        }
        else
        {
            echo "Data Not Inserted Successfully";
        }
    }

    function delete_demo_ot_type(Request $request)
    {
        $postData = $request->all();
        OtRequestOtBookingOtType::where(['id'=>$postData['demo_id']])->delete();
        echo "Item Deleted Successfully";
    }

    function store_ot_request_booking(Request $request,$packageId="")
    {
        if($post_data = $request->post())
        {
            if($packageId)
            {
                $ipdPackage = IpdTpaPacakageCart::with('ipdConsultationByIpid')->where(['status'=>1,'id'=>$packageId])->first();
                if(!$ipdPackage)
                {
                    return redirect()->back()->with('error','Invalid Package.');
                }
                else
                {
                    IpdTpaPacakageCart::with('ipdConsultationByIpid')->where(['status'=>1,'id'=>$packageId])->update(['status'=>3]);
                }
                $code = "PACKAGE";
                $patientType = 'ipd';
                $request->validate([
                    'ipid_opid'          => 'required',
                    'date_of_operation'  => 'required',
                    'type_of_surgery'    => 'required',
                    'surgery'            => 'required',
                    'surgon_doctor_code' => 'required',
                    'booking_type'       => 'required',
                ]);
            }
            else
            {
                $code = "OT";
                $patientType = $post_data['patient_type'];
                $request->validate([
                    'patient_type'       => 'required',
                    'ipid_opid'          => 'required',
                    'date_of_operation'  => 'required',
                    'type_of_surgery'    => 'required',
                    'surgery'            => 'required',
                    'service_head_id'    => 'required',
                    'service_master_id'  => 'required',
                    'surgon_doctor_code' => 'required',
                    'booking_type'       => 'required',
                ]);
                $checkIpdPackage = IPD_Consultation::with('tpaPackageCarts')
                            ->whereHas('tpaPackageCarts', function ($query) {
                                $query->where('status', '=', 1);
                            })
                            ->where(['ip_id'=>$data['opid_ipid']])->first();
                if($checkIpdPackage)
                {
                    return redirect()->back()->with('error','Invalid Ipid Package Already Booked.');
                }
            }   
        
            $service_master = get_service_master($post_data['service_master_id']);
            if($service_master==true)
            {
                $service_master_code = $service_master->sm_code;
            }
            else
            {
                $service_master_code = $post_data['service_master_id'];
            }

            $result_row = get_opd_consultations_ipd_consultation_by_id_by_type($post_data['ipid_opid'], $patientType);

            if($result_row['patient_status']==1)
            {
                $service_master_id = get_service_master_code($service_master_code)->id;
                $soc_service_charge = $this->get_soc_service_charge($result_row['company_id'], $post_data['service_head_id'], $service_master_id, $result_row['ward_id']);

                // =====================================================================
                // RATE CHECK: Determine the effective service rate.
                // Priority: SOC charge > package price > 0.
                // For package bookings the SOC charge and package price MUST match
                // (the popup in ot_charge validates this). We therefore always save
                // the SOC charge when it is > 0, falling back to package_price so the
                // two values are in sync and the popup never fires incorrectly.
                // =====================================================================
                $socRate     = (@$soc_service_charge->soc_charge > 0) ? (float)$soc_service_charge->soc_charge : 0;
                $packageRate = $packageId ? (float)(@$ipdPackage->package_price ?? 0) : 0;

                if ($socRate > 0) {
                    $serviceRate = $socRate;
                } elseif ($packageRate > 0) {
                    $serviceRate = $packageRate;
                } else {
                    $serviceRate = 0;
                }
                $rateIsZero = ($serviceRate == 0);
                // =====================================================================

                $anesthesia               = ($post_data['anesthesia'])               ? implode(', ', $post_data['anesthesia'])               : '';
                $anesthesist_doctor_code  = ($post_data['anesthesist_doctor_code'])  ? implode(', ', $post_data['anesthesist_doctor_code'])  : '';
                $equipment_id             = ($post_data['equipment_id'])             ? implode(', ', $post_data['equipment_id'])             : '';
                $circulatory_user_id      = ($post_data['circulatory_user_id'])      ? implode(', ', $post_data['circulatory_user_id'])      : '';
                $asistant_surgeon_doctor_code = ($post_data['asistant_surgeon_doctor_code']) ? implode(', ', $post_data['asistant_surgeon_doctor_code']) : '';
                $surub_nurse_user_id      = ($post_data['surub_nurse_user_id'])      ? implode(', ', $post_data['surub_nurse_user_id'])      : '';
                $technical_user_id        = ($post_data['technical_user_id'])        ? implode(', ', $post_data['technical_user_id'])        : '';

                $ins = new Ot_request_ot_booking;
                $ins->schedule_no            = get_today_order_id($code,'ot_request_ot_bookings');
                $ins->patient_type           = $patientType;
                $ins->schedule_date          = $post_data['effective_date'];
                $ins->ipd_tpa_pacakage_cart_id = $packageId;
                $ins->uhid                   = $post_data['uhid'];
                $ins->ipid_opid              = $post_data['ipid_opid'];
                $ins->doa                    = $result_row['doa'];
                $ins->patient_name           = $result_row['patient_name'];
                $ins->age_gender             = $result_row['age'].'/ '.$result_row['gender'];
                $ins->company_id             = $result_row['company_id'];
                $ins->company_name           = $result_row['company_name'];
                $ins->doctor_code            = $result_row['doctor_code'];
                $ins->doctor_name            = $result_row['doctor_name'];
                $ins->department_id          = $result_row['department_id'];
                $ins->department_name        = $result_row['department_name'];
                $ins->ward_id                = $result_row['ward_id'];
                $ins->ward_name              = $result_row['ward_name'];
                $ins->sub_ward_id            = $result_row['sub_ward_id'];
                $ins->sub_ward_name          = $result_row['sub_ward_name'];
                $ins->bed_id                 = $result_row['bed_id'];
                $ins->bed_name               = $result_row['bed_name'];
                $ins->address                = $result_row['patient_address'];
                $ins->balance                = '';
                $ins->date_of_operation      = $post_data['date_of_operation'];
                $ins->ot_type                = $post_data['ot_type_id'];
                $ins->pac_type               = $post_data['pac_type'];
                $ins->ot_type_name           = get_ot_masters_by_id($post_data['ot_type_id'])->name;
                $ins->type_of_surgery        = $post_data['type_of_surgery'];
                $ins->surgery                = $post_data['surgery'];
                $ins->service_head_id        = $post_data['service_head_id'];
                $ins->service_head_name      = get_service_head($post_data['service_head_id'])->name;
                $ins->service_master_code    = $service_master_code;
                $ins->service_master_name    = get_service_master_code($service_master_code)->service_name;
                $ins->soc_service_charge     = $serviceRate;   // use the checked rate
                $ins->surgon_doctor_code     = $post_data['surgon_doctor_code'];
                $ins->anesthesia             = $anesthesia;
                $ins->anesthetist_doctor_code = $anesthesist_doctor_code;
                $ins->equipment_id           = $equipment_id;
                $ins->start_time             = $post_data['start_time'];
                $ins->end_time               = $post_data['end_time'];
                $ins->assistant_surgon       = $asistant_surgeon_doctor_code;
                $ins->scrub_nurse            = $surub_nurse_user_id;
                $ins->circulatory_nurse      = $circulatory_user_id;
                $ins->ot_technician          = $technical_user_id;
                $ins->booking_type           = ($post_data['booking_type']=='Confirm') ? 1 : 0;
                $ins->request_booking_type   = get_patient_by_patient_code($post_data['uhid'])->patient_type;
                $ins->time_stamp             = time();
                $ins->center_code            = Auth()->User()->center_code;
                $ins->created_by_id          = Auth()->User()->id;
                $ins->created_by_name        = Auth()->User()->name;
                $ins->save();

                // Clear all session data
                $request->session()->forget(['anesthesia_data','anesthesist_doctor_code_data','equipment_id_data','asistant_surgeon_doctor_code_data','surub_nurse_user_id_data','circulatory_user_id_data','technical_user_id_data']);

                // Update OtRequestOtBookingOtType table
                OtRequestOtBookingOtType::where(['status'=>2])->update(['ot_request_booking_id'=>$ins->id,'status'=>1]);

                // =====================================================================
                // REDIRECT: warn if rate is 0, otherwise normal success
                // =====================================================================
                if ($rateIsZero) {
                    return redirect('ot/transaction/request-ot-booking')
                        ->with('warning', 'OT Booking saved successfully. However, the Service / OT Rate is ₹0 — please confirm and update the rate before proceeding.');
                } else {
                    return redirect('ot/transaction/request-ot-booking')
                        ->with('success', 'Data Inserted successfully.');
                }
                // =====================================================================
            }
            else
            {
                return redirect()->back()->with('error','Invalid Data.');
            }
        }
    }

    function update_request_ot_booking(Request $request, $id, $timestamps)
    {
        $page_data = get_current_page_data();
        $results = [];
        $results['user']          = User::where('status',1)->orderBy('id','DESC')->get();
        $results['doctor']        = DB::table('members')->where('status',1)->get();
        $results['equipment']     = Ot_equipment::where('status',1)->get();
        $results['ot_master']     = Ot_master::where('status',1)->get();
        $results['deliveryType']  = OtDeliveryType::where('status',1)->get();
        $results['birthTypes']    = OtBirthType::where('status',1)->get();
        $results['genders']       = DB::table('genders')->where('status',1)->get();
        $results['otTypes']       = OtRequestOtBookingOtType::orWhere(['ot_request_booking_id'=>$id,'status'=>2])->get();
        $results['surgeryTypes']  = Ot_request_ot_surgery_type::where(['status'=>2])->get();
        $results['ot_req_booking']= Ot_request_ot_booking::where(['booking_type'=>0,'status'=>1])->get();
        $results['rows']          = Ot_request_ot_booking::where(['id'=>$id, 'time_stamp'=>$timestamps])->first();

        // Store anesthesia data into session
        if (!$request->session()->has('anesthesia_data')) 
        {
            if($results['rows']->anesthesia)
            {
                $anesthesia = explode(', ', $results['rows']->anesthesia);
                $anesthesia_data = [];
                foreach ($anesthesia as $anesthesia_item) {
                    array_push($anesthesia_data, ['anesthesia' => $anesthesia_item]);
                }
                $request->session()->put('anesthesia_data', $anesthesia_data);
                session()->save();
            }
        }
        
        // Store anesthetist_doctor_code data into session
        if (!$request->session()->has('anesthesist_doctor_code_data')) 
        {
            if($results['rows']->anesthetist_doctor_code)
            {
                $anesthetist_doctor_code = explode(', ', $results['rows']->anesthetist_doctor_code);
                $anesthesist_doctor_code_data = array();
                foreach ($anesthetist_doctor_code as $anesthetist_doctor_code_item) {
                    array_push($anesthesist_doctor_code_data, ['anesthesist_doctor_code' => $anesthetist_doctor_code_item]);
                }
                $request->session()->put('anesthesist_doctor_code_data', $anesthesist_doctor_code_data);
                session()->save();
            }
        }

        // Store equipment_id data into session
        if (!$request->session()->has('equipment_id_data')) 
        {
            if($results['rows']->equipment_id)
            {
                $equipment_ids = explode(', ', $results['rows']->equipment_id);
                $equipment_id_data = array();
                foreach ($equipment_ids as $equipment_id) {
                    array_push($equipment_id_data, ['equipment_id' => $equipment_id]);
                }
                $request->session()->put('equipment_id_data', $equipment_id_data);
                session()->save();
            }
        }
        
        // Store assistant_surgeon data into session
        if (!$request->session()->has('asistant_surgeon_doctor_code_data')) 
        {
            if($results['rows']->assistant_surgon)
            {
                $assistant_surgeons = explode(', ', $results['rows']->assistant_surgon);
                $asistant_surgeon_doctor_code_data = array();
                foreach ($assistant_surgeons as $assistant_surgeon) {
                    array_push($asistant_surgeon_doctor_code_data, ['asistant_surgeon_doctor_code' => $assistant_surgeon]);
                }
                $request->session()->put('asistant_surgeon_doctor_code_data', $asistant_surgeon_doctor_code_data); 
                session()->save();
            }
        }

        if (!$request->session()->has('surub_nurse_user_id_data')) 
        {
            if($results['rows']->scrub_nurse)
            {
                $scrub_nurses = explode(', ', $results['rows']->scrub_nurse);
                $surub_nurse_user_id_data = array();
                foreach ($scrub_nurses as $scrub_nurse) {
                    array_push($surub_nurse_user_id_data, ['surub_nurse_user_id' => $scrub_nurse]);
                }
                $request->session()->put('surub_nurse_user_id_data', $surub_nurse_user_id_data);
                session()->save();
            }
        }

        if (!$request->session()->has('circulatory_user_id_data')) 
        {
            if($results['rows']->circulatory_nurse)
            {
                $circulatory_nurses = explode(', ', $results['rows']->circulatory_nurse);
                $circulatory_user_id_data = array();
                foreach ($circulatory_nurses as $circulatory_nurse) {
                    array_push($circulatory_user_id_data, ['circulatory_user_id' => $circulatory_nurse]);
                }
                $request->session()->put('circulatory_user_id_data', $circulatory_user_id_data);
                session()->save();
            }
        }

        if (!$request->session()->has('technical_user_id_data')) 
        {
            if($results['rows']->ot_technician)
            {
                $ot_technicians = explode(', ', $results['rows']->ot_technician);
                $technical_user_id_data = array();
                foreach ($ot_technicians as $ot_technician) {
                    array_push($technical_user_id_data, ['technical_user_id' => $ot_technician]);
                }
                $request->session()->put('technical_user_id_data', $technical_user_id_data);
                session()->save();
            }
        }
        
        $results['ipdPackages'] = IpdTpaPacakageCart::with('ipdConsultationByIpid')
                                  ->whereHas('ipdConsultationByIpid', function ($query) {
                                    $query->where(['patient_type'=>1,'consultation_type'=>Auth()->User()->user_type,'package_status'=>'package'])
                                          ->where('status', '!=', 3);
                                  })
                                  ->where(['status'=>1])
                                  ->limit(200)->get();

        if($post_data = $request->post())
        {
            $service_master = get_service_master($post_data['service_master_id']);
            if($service_master==true)
            {
                $service_master_code = $service_master->sm_code;
            }
            else
            {
                $service_master_code = $post_data['service_master_id'];
            }

            $result_row = get_opd_consultations_ipd_consultation_by_id_by_type($post_data['ipid_opid'], $post_data['patient_type']);
            $service_master_id = get_service_master_code($service_master_code)->id;
            $soc_service_charge = $this->get_soc_service_charge($result_row['company_id'], $post_data['service_head_id'], $service_master_id, $result_row['ward_id']);

            // =====================================================================
            // RATE CHECK: Determine the effective service rate for update
            // =====================================================================
            $serviceRate = (@$soc_service_charge->soc_charge) ? $soc_service_charge->soc_charge : 0;
            $rateIsZero  = (empty($serviceRate) || $serviceRate == 0);
            // =====================================================================

            $anesthesia               = ($post_data['anesthesia'])               ? implode(', ', $post_data['anesthesia'])               : '';
            $anesthesist_doctor_code  = ($post_data['anesthesist_doctor_code'])  ? implode(', ', $post_data['anesthesist_doctor_code'])  : '';
            $equipment_id             = ($post_data['equipment_id'])             ? implode(', ', $post_data['equipment_id'])             : '';
            $circulatory_user_id      = ($post_data['circulatory_user_id'])      ? implode(', ', $post_data['circulatory_user_id'])      : '';
            $asistant_surgeon_doctor_code = ($post_data['asistant_surgeon_doctor_code']) ? implode(', ', $post_data['asistant_surgeon_doctor_code']) : '';
            $surub_nurse_user_id      = ($post_data['surub_nurse_user_id'])      ? implode(', ', $post_data['surub_nurse_user_id'])      : '';
            $technical_user_id        = ($post_data['technical_user_id'])        ? implode(', ', $post_data['technical_user_id'])        : '';

            $ins['date_of_operation']     = $post_data['date_of_operation'];
            $ins['ot_type']               = $post_data['ot_type_id'];
            $ins['pac_type']              = $post_data['pac_type'];
            $ins['ot_type_name']          = get_ot_masters_by_id($post_data['ot_type_id'])->name;
            $ins['type_of_surgery']       = $post_data['type_of_surgery'];
            $ins['surgery']               = $post_data['surgery'];
            $ins['service_head_id']       = $post_data['service_head_id'];
            $ins['service_head_name']     = get_service_head($post_data['service_head_id'])->name;
            $ins['service_master_code']   = $service_master_code;
            $ins['service_master_name']   = get_service_master_code($service_master_code)->service_name;
            $ins['soc_service_charge']    = $serviceRate;   // use the checked rate
            $ins['surgon_doctor_code']    = $post_data['surgon_doctor_code'];
            $ins['anesthesia']            = $anesthesia;
            $ins['anesthetist_doctor_code'] = $anesthesist_doctor_code;
            $ins['equipment_id']          = $equipment_id;
            $ins['start_time']            = $post_data['start_time'];
            $ins['end_time']              = $post_data['end_time'];
            $ins['assistant_surgon']      = $asistant_surgeon_doctor_code;
            $ins['scrub_nurse']           = $surub_nurse_user_id;
            $ins['circulatory_nurse']     = $circulatory_user_id;
            $ins['ot_technician']         = $technical_user_id;
            $ins['booking_type']          = ($post_data['booking_type']=='Confirm') ? 1 : 0;

            Ot_request_ot_booking::where(['id'=>$id, 'time_stamp'=>$timestamps])->update($ins);

            $request->session()->forget(['anesthesia_data','anesthesist_doctor_code_data','equipment_id_data','asistant_surgeon_doctor_code_data','surub_nurse_user_id_data','circulatory_user_id_data','technical_user_id_data']);

            // Update OtRequestOtBookingOtType table
            OtRequestOtBookingOtType::where(['status'=>2])->update(['ot_request_booking_id'=>$id,'status'=>1]);

            // =====================================================================
            // REDIRECT: warn if rate is 0, otherwise normal success
            // =====================================================================
            if ($rateIsZero) {
                return redirect('ot/transaction/request-ot-booking')
                    ->with('warning', 'OT Booking updated successfully. However, the Service / OT Rate is ₹0 — please confirm and update the rate before proceeding.');
            } else {
                return redirect('ot/transaction/request-ot-booking')
                    ->with('success', 'Data Update Successfully.');
            }
            // =====================================================================
        }
        else
        {
            return view('ot/request_ot_booking',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'id'=>$id,'timestamps'=>$timestamps]);
        }
    }

    function consent_for_anesthesia(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = '';
        $results = [];
        return view('ot/consent_for_anesthesia',['results'=>$results,'page_data'=>$page_data]);
    }

    function consent_for_high_risk_operation(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = '';
        $results = [];
        return view('ot/consent_for_high_risk_operation',['results'=>$results,'page_data'=>$page_data]);
    }

    function consent_for_surgery(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = '';
        $results = [];
        return view('ot/consent_for_surgery',['results'=>$results,'page_data'=>$page_data]);
    }

    function ot_charge(Request $request, $charge_id='', $timestamps='')
    {
        $page_data = get_current_page_data();
        $results = OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        $page_data['postOts'] = [];

        $results['ot_req_booking'] = Ot_request_ot_booking::with('ipdConsultation')
                                    ->where(['status'=>1,'booking_type'=>1,'request_booking_type'=>Auth()->User()->user_type])->orderBy('id','desc')->get();
        if($charge_id && $timestamps)
        {
            $results['booking_detail'] = Ot_request_ot_booking::with(['ipdTpaPackageCart','ipdConsultation'])->where(['id'=>$charge_id,'time_stamp'=>$timestamps])->first();
            if($results['booking_detail']['ipdConsultation']->status==3)
            {
                return redirect()->back()->with('error','The patient has already been discharged.');
            }

            $results['grades'] = OtChargeGrade::where(['status'=>1])->get();
            $results['types']  = OtChargeType::where(['status'=>1])->get();
            
            $company = get_company_by_id($results['booking_detail']->company_id);
            if($company->dependent==null || $company->dependent=='')
            {
                $companyID = $results['booking_detail']->company_id;
            }
            else
            {
                $companyID = $company->dependent;
            }
            $results['ot_charge']      = Ot_charge_master::where(['company_id'=>$companyID,'ward_id'=>$results['booking_detail']->ward_id, 'service_head_id'=>$results['booking_detail']->service_head_id,'service_id'=>$results['booking_detail']->service_master_code])->first();  
            $results['ot_charge_cart'] = Ot_charge_master_cart::where(['charge_master_id'=>$results['ot_charge']->charge_master_id])->get();
        }

        return view('ot/ot_charge',['results'=>$results,'page_data'=>$page_data,'charge_id'=>$charge_id,'timestamps'=>$timestamps]);
    }

    function update_ot_bookings(Request $request, $charge_id='', $timestamps='')
    {
        $data = $request->all();
        print_r($data);
    }

    function post_ot_charge(Request $request, $charge_id, $timestamps)
    {
        $results['booking_detail'] = Ot_request_ot_booking::where(['id'=>$charge_id,'time_stamp'=>$timestamps, 'status'=>1])->first();
        $postData = $request->post();

        if($results['booking_detail'])
        {
            // ------------------------------------------------------------------
            // updateCharge: only update grade/type/discount on the booking row
            // ------------------------------------------------------------------
            if(@$postData['updateCharge'] == 1)
            {
                $up['charge_type']       = $postData['ot_type'];
                $up['charge_grade']      = $postData['ot_grade'];
                $up['discount_percent']  = $postData['discount_percent'];
                $up['date_of_operation'] = $postData['date_of_operation'];
                Ot_request_ot_booking::where(['id'=>$results['booking_detail']->id,'time_stamp'=>$timestamps,'status'=>1])->update($up);
                return redirect()->back()->with('success','Data Update Successfully.');
            }

            // ------------------------------------------------------------------
            // Resolve company (use parent company if dependent)
            // ------------------------------------------------------------------
            $company = get_company_by_id($results['booking_detail']['company_id']);
            $company_id = ($company->dependent && $company->dependent != '') ? $company->dependent : $company->id;

            // ------------------------------------------------------------------
            // Resolve effective SOC charge for this booking.
            // Use the stored soc_service_charge; if 0 fall back to package price.
            // This ensures Package Charge == SOC Charge and the popup never fires.
            // ------------------------------------------------------------------
            $storedSocCharge = (float)$results['booking_detail']->soc_service_charge;
            if ($storedSocCharge == 0 && $results['booking_detail']->ipd_tpa_pacakage_cart_id) {
                $ipdPkg = IpdTpaPacakageCart::find($results['booking_detail']->ipd_tpa_pacakage_cart_id);
                $storedSocCharge = $ipdPkg ? (float)$ipdPkg->package_price : 0;
                // Sync the stored value so future calls are consistent
                Ot_request_ot_booking::where(['id'=>$charge_id,'time_stamp'=>$timestamps])
                    ->update(['soc_service_charge' => $storedSocCharge]);
                $results['booking_detail']->soc_service_charge = $storedSocCharge;
            }

            // ------------------------------------------------------------------
            // Discount calculation from SOC master
            // ------------------------------------------------------------------
            $service_master_id = get_service_master_code($results['booking_detail']['service_master_code'])->id;
            $soc_service_master_discount = DB::table('soc_service_master_discounts')
                ->where([
                    'company_id'      => $results['booking_detail']['company_id'],
                    'service_head_id' => $results['booking_detail']['service_head_id'],
                    'service_master_id'=> $service_master_id,
                    'ward_master_id'  => $results['booking_detail']['ward_id'],
                ])
                ->whereIn('billing_head_id',[4,5])
                ->first();

            $discount_type = $discount_type_amount = $discount_amt = '';
            if (@$soc_service_master_discount->discount_type == 'percent') {
                $discount_type        = 'percent';
                $discount_type_amount = $soc_service_master_discount->discount_amt;
                $discount_amt         = ($storedSocCharge * $soc_service_master_discount->discount_amt) / 100;
            } elseif (@$soc_service_master_discount->discount_type == 'fixed') {
                $discount_type        = 'fixed';
                $discount_type_amount = $soc_service_master_discount->discount_amt;
                $discount_amt         = $soc_service_master_discount->discount_amt;
            }

            // ------------------------------------------------------------------
            // Load OT charge master
            // ------------------------------------------------------------------
            $results['ot_charge'] = Ot_charge_master::where([
                'company_id'      => $company_id,
                'ward_id'         => $results['booking_detail']->ward_id,
                'service_head_id' => $results['booking_detail']->service_head_id,
                'service_id'      => $results['booking_detail']->service_master_code,
            ])->first();

            $ot_post_id = get_today_order_id('OTPOST','ot_charge_posts');

            // ------------------------------------------------------------------
            // Insert OT charge post header
            // ------------------------------------------------------------------
            $ins = new Ot_charge_post;
            $ins->ot_post_id               = $ot_post_id;
            $ins->ipd_tpa_pacakage_cart_id = $results['booking_detail']->ipd_tpa_pacakage_cart_id;
            $ins->ot_grade                 = @$postData['ot_grade'];
            $ins->ot_type                  = @$postData['ot_type'];
            $ins->schedule_no              = $results['booking_detail']->schedule_no;
            $ins->patient_type             = $results['booking_detail']->patient_type;
            $ins->schedule_date            = $results['booking_detail']->schedule_date;
            $ins->uhid                     = $results['booking_detail']->uhid;
            $ins->ipid_opid                = $results['booking_detail']->ipid_opid;
            $ins->doa                      = $results['booking_detail']->doa;
            $ins->patient_name             = $results['booking_detail']->patient_name;
            $ins->age_gender               = $results['booking_detail']->age_gender;
            $ins->company_id               = $results['booking_detail']->company_id;
            $ins->company_name             = $results['booking_detail']->company_name;
            $ins->doctor_code              = $results['booking_detail']->doctor_code;
            $ins->doctor_name              = $results['booking_detail']->doctor_name;
            $ins->department_id            = $results['booking_detail']->department_id;
            $ins->department_name          = $results['booking_detail']->department_name;
            $ins->ward_id                  = $results['booking_detail']->ward_id;
            $ins->ward_name                = $results['booking_detail']->ward_name;
            $ins->sub_ward_id              = $results['booking_detail']->sub_ward_id;
            $ins->sub_ward_name            = $results['booking_detail']->sub_ward_name;
            $ins->bed_id                   = $results['booking_detail']->bed_id;
            $ins->bed_name                 = $results['booking_detail']->bed_name;
            $ins->address                  = $results['booking_detail']->address;
            $ins->balance                  = $results['booking_detail']->balance;
            $ins->date_of_operation        = @$postData['date_of_operation'];
            $ins->ot_type                  = $results['booking_detail']->ot_type;       // fixed: was ot_type_id
            $ins->ot_type_name             = $results['booking_detail']->ot_type_name;  // fixed: was ot_type_id
            $ins->type_of_surgery          = $results['booking_detail']->type_of_surgery;
            $ins->surgery                  = $results['booking_detail']->surgery;
            $ins->service_head_id          = $results['booking_detail']->service_head_id;
            $ins->service_head_name        = $results['booking_detail']->service_head_name;
            $ins->service_master_code      = $results['booking_detail']->service_master_code;
            $ins->service_master_name      = $results['booking_detail']->service_master_name;
            $ins->soc_service_charge       = $storedSocCharge;   // always correct now
            $ins->discount_type            = $discount_type;
            $ins->discount_type_amount     = $discount_type_amount;
            $ins->discount_amount          = $discount_amt;
            $ins->anesthesia               = $results['booking_detail']->anesthesia;
            $ins->anesthetist_doctor_code  = $results['booking_detail']->anesthetist_doctor_code;
            $ins->equipment_id             = $results['booking_detail']->equipment_id;
            $ins->start_time               = $results['booking_detail']->start_time;
            $ins->end_time                 = $results['booking_detail']->end_time;
            $ins->assistant_surgon         = $results['booking_detail']->assistant_surgon;
            $ins->scrub_nurse              = $results['booking_detail']->scrub_nurse;
            $ins->circulatory_nurse        = $results['booking_detail']->circulatory_nurse;
            $ins->ot_technician            = $results['booking_detail']->ot_technician;
            $ins->ot_charge_master_id      = @$results['ot_charge']->charge_master_id;
            $ins->total_ot_charge_amt      = @$results['ot_charge']->total_amount;
            $ins->booking_type             = $results['booking_detail']->booking_type;
            $ins->charge_post_type         = $results['booking_detail']->request_booking_type;
            $ins->time_stamp               = mt_rand(0000000000,9999999999);
            $ins->center_code              = Auth()->User()->center_code;
            $ins->created_by_id            = Auth()->User()->id;
            $ins->created_by_name          = Auth()->User()->name;
            $ins->save();

            // ------------------------------------------------------------------
            // AUTO BIFURCATION: Post each OT charge cart item.
            // Procedure charges are applied at 100% — no user confirmation needed.
            // The ot_service_charge_amount from the cart is used as-is.
            // ------------------------------------------------------------------
            $get_ot_charge_carts = Ot_charge_master_cart::where(['charge_master_id' => @$results['ot_charge']->charge_master_id])->get();
            foreach($get_ot_charge_carts as $get_ot_charge_cart)
            {
                // Auto-calculate bifurcated amount:
                // If charge type is 'percent' → apply % of soc_service_charge
                // If charge type is 'fixed'   → use the fixed amount directly
                // Default (blank / any other) → use stored ot_service_charge_amount at 100%
                $bifurcatedAmount = 0;
                if ($get_ot_charge_cart->ot_service_charge_type == 'percent') {
                    $bifurcatedAmount = ($storedSocCharge * (float)$get_ot_charge_cart->ot_service_charge_type_amount) / 100;
                } elseif ($get_ot_charge_cart->ot_service_charge_type == 'fixed') {
                    $bifurcatedAmount = (float)$get_ot_charge_cart->ot_service_charge_type_amount;
                } else {
                    // 100% of stored charge amount
                    $bifurcatedAmount = (float)$get_ot_charge_cart->ot_service_charge_amount;
                }

                $dbIns = new Ot_charge_post_cart;
                $dbIns->ot_post_id                    = $ot_post_id;
                $dbIns->schedule_no                   = $results['booking_detail']->schedule_no;
                $dbIns->charge_master_id              = @$results['ot_charge']->charge_master_id;
                $dbIns->uhid                          = $results['booking_detail']->uhid;
                $dbIns->ipid_opid                     = $results['booking_detail']->ipid_opid;
                $dbIns->company_id                    = $get_ot_charge_cart->company_id;
                $dbIns->company_name                  = $get_ot_charge_cart->company_name;
                $dbIns->ward_id                       = $get_ot_charge_cart->ward_id;
                $dbIns->ward_name                     = $get_ot_charge_cart->ward_name;
                $dbIns->department_id                 = $results['booking_detail']->department_id;
                $dbIns->department_name               = $results['booking_detail']->department_name; // fixed: was department_id
                $dbIns->service_head_id               = $get_ot_charge_cart->service_head_id;
                $dbIns->service_head_name             = $get_ot_charge_cart->service_head_name;
                $dbIns->service_master_code           = $get_ot_charge_cart->service_master_code;
                $dbIns->service_master_name           = $get_ot_charge_cart->service_master_name;
                $dbIns->soc_service_charge            = $get_ot_charge_cart->soc_service_charge;
                $dbIns->ot_service_head_code          = $get_ot_charge_cart->ot_service_head_code;
                $dbIns->ot_service_head_name          = $get_ot_charge_cart->ot_service_head_name;
                $dbIns->ot_service_code               = $get_ot_charge_cart->ot_service_code;
                $dbIns->ot_service_name               = $get_ot_charge_cart->ot_service_name;
                $dbIns->ot_service_charge_type        = $get_ot_charge_cart->ot_service_charge_type;
                $dbIns->ot_service_charge_type_amount = $get_ot_charge_cart->ot_service_charge_type_amount;
                $dbIns->ot_service_charge_amount      = $bifurcatedAmount; // auto-bifurcated at 100%
                $dbIns->center_code                   = Auth()->User()->center_code;
                $dbIns->created_by_id                 = Auth()->User()->id;
                $dbIns->created_by_name               = Auth()->User()->name;
                $dbIns->save();
            }

            // Mark booking as posted
            Ot_request_ot_booking::where(['id'=>$charge_id,'time_stamp'=>$timestamps])->update(['status'=>2]);
            return redirect('ot/transaction/ot-charge')->with('success','OT Posted Successfully.');
        }
        else
        {
            return redirect()->back()->with('error','Invalid Url.');
        }
    }

    function implant_use(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = '';
        $results = [];
        return view('ot/implant_use',['results'=>$results,'page_data'=>$page_data]);
    }

    function cancel_request_ot_booking(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $request->validate([
                'remarks'        => 'required|string',
                'request_row_id' => 'required',
            ]);
            $row = Ot_request_ot_booking::where(['status'=>1,'id'=>$post_data['request_row_id']])->first();
            if($row)
            {
                $data['cancelled_by_id']   = Auth()->User()->id;
                $data['cancelled_by_name'] = Auth()->User()->name;
                $data['remarks']           = $post_data['remarks'];
                $data['cancellation_date'] = time();
                $data['status']            = 3;
                Ot_request_ot_booking::where(['status'=>1,'id'=>$post_data['request_row_id']])->update($data);
                return redirect()->back()->with('success','OT Booking Cancelled Successfully.');
            }
        }
    }
}