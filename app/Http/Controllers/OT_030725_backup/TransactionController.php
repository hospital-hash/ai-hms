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
use DB;
error_reporting(0);

class TransactionController extends OTMasterController
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
    }
    function request_ot_booking(Request $request)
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
        if($post_data = $request->post())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $results['ot_req_booking'] = Ot_request_ot_booking::whereBetween('created_at',[$from_date,$to_date])->where(['status'=>1])->orderBy('id','DESC')->get();
        }
        else
        {
            $results['ot_req_booking'] = Ot_request_ot_booking::where(['status'=>1])->get();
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
    function store_ot_request_booking(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'patient_type'  => 'required',
                'ipid_opid'  => 'required',
                'date_of_operation'  => 'required',
                'type_of_surgery'  => 'required',
                'surgery'  => 'required',
                'service_head_id'  => 'required',
                'service_master_id'  => 'required',
                'surgon_doctor_code'  => 'required',
                'booking_type'  => 'required',
            ]);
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
            if($result_row==true)
            {
                $service_master_id = get_service_master_code($service_master_code)->id;
                $soc_service_charge = $this->get_soc_service_charge($result_row['company_id'], $post_data['service_head_id'], $service_master_id, $result_row['ward_id']);
                
                $anesthesia = ($post_data['anesthesia']) ? implode(', ', $post_data['anesthesia']) : '';
                $anesthesist_doctor_code = ($post_data['anesthesist_doctor_code']) ? implode(', ', $post_data['anesthesist_doctor_code']) : '';
                $equipment_id = ($post_data['equipment_id']) ? implode(', ', $post_data['equipment_id']) : '';
                $circulatory_user_id = ($post_data['circulatory_user_id']) ? implode(', ', $post_data['circulatory_user_id']) : '';
                $asistant_surgeon_doctor_code = ($post_data['asistant_surgeon_doctor_code']) ? implode(', ', $post_data['asistant_surgeon_doctor_code']) : '';
                $surub_nurse_user_id = ($post_data['surub_nurse_user_id']) ? implode(', ', $post_data['surub_nurse_user_id']) : '';
                $technical_user_id = ($post_data['technical_user_id']) ? implode(', ', $post_data['technical_user_id']) : '';

                $ins = new Ot_request_ot_booking;
                $ins->schedule_no = get_today_order_id('OT','ot_request_ot_bookings');
                $ins->patient_type = $post_data['patient_type'];
                $ins->schedule_date = $post_data['effective_date'];
                $ins->uhid = $post_data['uhid'];
                $ins->ipid_opid = $post_data['ipid_opid'];
                $ins->doa = $result_row['doa'];
                $ins->patient_name = $result_row['patient_name'];
                $ins->age_gender = $result_row['age'].'/ '.$result_row['gender'];
                $ins->company_id = $result_row['company_id'];
                $ins->company_name = $result_row['company_name'];
                $ins->doctor_code = $result_row['doctor_code'];
                $ins->doctor_name = $result_row['doctor_name'];
                $ins->department_id = $result_row['department_id'];
                $ins->department_name = $result_row['department_name'];
                $ins->ward_id = $result_row['ward_id'];
                $ins->ward_name = $result_row['ward_name'];
                $ins->sub_ward_id = $result_row['sub_ward_id'];
                $ins->sub_ward_name = $result_row['sub_ward_name'];
                $ins->bed_id = $result_row['bed_id'];
                $ins->bed_name = $result_row['bed_name'];
                $ins->address = $result_row['patient_address'];
                $ins->balance = '';
                $ins->date_of_operation = $post_data['date_of_operation'];
                $ins->ot_type = $post_data['ot_type_id'];
                $ins->ot_type_name = get_ot_masters_by_id($post_data['ot_type_id'])->name;
                $ins->type_of_surgery = $post_data['type_of_surgery'];
                $ins->surgery = $post_data['surgery'];
                $ins->service_head_id = $post_data['service_head_id'];
                $ins->service_head_name = get_service_head($post_data['service_head_id'])->name;
                $ins->service_master_code = $service_master_code;
                $ins->service_master_name = get_service_master_code($service_master_code)->service_name;
                $ins->soc_service_charge = @$soc_service_charge->soc_charge;
                $ins->surgon_doctor_code = $post_data['surgon_doctor_code'];
                $ins->anesthesia =$anesthesia;
                $ins->anesthetist_doctor_code = $anesthesist_doctor_code;
                $ins->equipment_id = $equipment_id;
                $ins->start_time = $post_data['start_time'];
                $ins->end_time = $post_data['end_time'];
                $ins->assistant_surgon = $asistant_surgeon_doctor_code;
                $ins->scrub_nurse = $surub_nurse_user_id;
                $ins->circulatory_nurse = $circulatory_user_id;
                $ins->ot_technician = $technical_user_id;
                $ins->booking_type = ($post_data['booking_type']=='Confirm') ? 1 : 0;
                $ins->request_booking_type = get_patient_by_patient_code($post_data['uhid'])->patient_type;
                $ins->time_stamp = time();
                $ins->center_code = Auth()->User()->center_code;
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->save();
                ##### clear all session data
                $request->session()->forget(['anesthesia_data','anesthesist_doctor_code_data','equipment_id_data','asistant_surgeon_doctor_code_data','surub_nurse_user_id_data','circulatory_user_id_data','technical_user_id_data']);
                ########### udpate ot request booking id in OtRequestOtBookingOtType table 
                OtRequestOtBookingOtType::where(['status'=>2])->update(['ot_request_booking_id'=>$ins->id,'status'=>1]);
                return redirect()->back()->with('success','Data Inserted successfully.');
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
        $results['user'] = User::where('status',1)->orderBy('id','DESC')->get();
        $results['doctor'] = DB::table('members')->where('status',1)->get();
        $results['equipment'] = Ot_equipment::where('status',1)->get();
        $results['ot_master'] = Ot_master::where('status',1)->get();
        $results['deliveryType'] = OtDeliveryType::where('status',1)->get();
        $results['birthTypes'] = OtBirthType::where('status',1)->get();
        $results['genders'] = DB::table('genders')->where('status',1)->get();
        $results['otTypes'] = OtRequestOtBookingOtType::orWhere(['ot_request_booking_id'=>$id,'status'=>2])->get();
        $results['surgeryTypes'] = Ot_request_ot_surgery_type::where(['status'=>2])->get();
        $results['ot_req_booking'] = Ot_request_ot_booking::where(['status'=>1])->get();
        $results['rows'] = Ot_request_ot_booking::where(['id'=>$id, 'time_stamp'=>$timestamps])->first();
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


            $anesthesia = ($post_data['anesthesia']) ? implode(', ', $post_data['anesthesia']) : '';
            $anesthesist_doctor_code = ($post_data['anesthesist_doctor_code']) ? implode(', ', $post_data['anesthesist_doctor_code']) : '';
            $equipment_id = ($post_data['equipment_id']) ? implode(', ', $post_data['equipment_id']) : '';
            $circulatory_user_id = ($post_data['circulatory_user_id']) ? implode(', ', $post_data['circulatory_user_id']) : '';
            $asistant_surgeon_doctor_code = ($post_data['asistant_surgeon_doctor_code']) ? implode(', ', $post_data['asistant_surgeon_doctor_code']) : '';
            $surub_nurse_user_id = ($post_data['surub_nurse_user_id']) ? implode(', ', $post_data['surub_nurse_user_id']) : '';
            $technical_user_id = ($post_data['technical_user_id']) ? implode(', ', $post_data['technical_user_id']) : '';
            
            

            $ins['date_of_operation'] = $post_data['date_of_operation'];
            $ins['ot_type'] = $post_data['ot_type_id'];
            $ins['ot_type_name'] = get_ot_masters_by_id($post_data['ot_type_id'])->name;
            $ins['type_of_surgery'] = $post_data['type_of_surgery'];
            $ins['surgery'] = $post_data['surgery'];
            $ins['service_head_id'] = $post_data['service_head_id'];
            $ins['service_head_name'] = get_service_head($post_data['service_head_id'])->name;
            $ins['service_master_code'] = $service_master_code;
            $ins['service_master_name'] = get_service_master_code($service_master_code)->service_name;
            $ins['soc_service_charge'] = @$soc_service_charge->soc_charge;
            $ins['surgon_doctor_code'] = $post_data['surgon_doctor_code'];
            $ins['anesthesia'] =$anesthesia;
            $ins['anesthetist_doctor_code'] = $anesthesist_doctor_code;
            $ins['equipment_id'] = $equipment_id;
            $ins['start_time'] = $post_data['start_time'];
            $ins['end_time'] = $post_data['end_time'];
            $ins['assistant_surgon'] = $asistant_surgeon_doctor_code;
            $ins['scrub_nurse'] = $surub_nurse_user_id;
            $ins['circulatory_nurse'] = $circulatory_user_id;
            $ins['ot_technician'] = $technical_user_id;
            $ins['booking_type'] = ($post_data['booking_type']=='Confirm') ? 1 : 0;
            Ot_request_ot_booking::where(['id'=>$id, 'time_stamp'=>$timestamps])->update($ins);
            ########### udpate ot request booking id in OtRequestOtBookingOtType table 
            OtRequestOtBookingOtType::where(['status'=>2])->update(['ot_request_booking_id'=>$id,'status'=>1]);
            return redirect('ot/transaction/request-ot-booking')->with('success','Data Update Successfully.');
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
        $page_data['postOts'] = [];//Ot_charge_post::get();
        $results['ot_req_booking'] = Ot_request_ot_booking::where(['status'=>1])->orderBy('id','desc')->get();
        if($charge_id && $timestamps)
        {
            $results['grades'] = OtChargeGrade::where(['status'=>1])->get();
            $results['types'] = OtChargeType::where(['status'=>1])->get();
            $results['booking_detail'] = Ot_request_ot_booking::where(['id'=>$charge_id,'time_stamp'=>$timestamps])->first();
            $company = get_company_by_id($results['booking_detail']->company_id);
            if($company->dependent==null ||$company->dependent=='')
            {
                $companyID = $results['booking_detail']->company_id;
            }
            else
            {
                $companyID = $company->dependent;
            }
            $results['ot_charge'] = Ot_charge_master::where(['company_id'=>$companyID,'ward_id'=>$results['booking_detail']->ward_id, 'service_head_id'=>$results['booking_detail']->service_head_id,'service_id'=>$results['booking_detail']->service_master_code])->first();  
            $results['ot_charge_cart'] = Ot_charge_master_cart::where(['charge_master_id'=>$results['ot_charge']->charge_master_id])->get();
        }
        else
        {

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
        ##########  check request data is valid or not
        $results['booking_detail'] = Ot_request_ot_booking::where(['id'=>$charge_id,'time_stamp'=>$timestamps, 'status'=>1])->first();
        $postData = $request->all();
        if($results['booking_detail'])
        {
            
            $company = get_company_by_id($results['booking_detail']['company_id']);
            if($company->dependent==true)
            {
                $company_id = $company->dependent;
            }
            else
            {
                $company_id = $company->id;
            }
            ########## get soc service master discount
            $service_master_id = get_service_master_code($results['booking_detail']['service_master_code'])->id;
            $soc_service_master_discount = DB::table('soc_service_master_discounts')->where(['company_id'=>$results['booking_detail']['company_id'],'service_head_id'=>$results['booking_detail']['service_head_id'],'service_master_id'=>$service_master_id,'ward_master_id'=>$results['booking_detail']['ward_id']])->whereIn('billing_head_id',[4,5])->first();
            if(@$soc_service_master_discount->discount_type==null || $soc_service_master_discount->discount_type=='')
            {
                $discount_type = '';
                $discount_type_amount = '';
                $discount_amt = '';
            }
            else
            {
                if(@$soc_service_master_discount->discount_type=='percent')
                {
                    $discount_type = $soc_service_master_discount->discount_type;
                    $discount_type_amount = $soc_service_master_discount->discount_amt;
                    $discount_amt = ($results['booking_detail']->soc_service_charge * @$soc_service_master_discount->discount_amt)/100;
                }
                if(@$soc_service_master_discount->discount_type=='fixed')
                {
                    $discount_type = $soc_service_master_discount->discount_type;
                    $discount_type_amount = $soc_service_master_discount->discount_amt;
                    $discount_amt = @$soc_service_master_discount->discount_amt;
                }
            }
            ##########  get ot charge
            $results['ot_charge'] = Ot_charge_master::where(['company_id'=>$company_id,'ward_id'=>$results['booking_detail']->ward_id, 'service_head_id'=>$results['booking_detail']->service_head_id,'service_id'=>$results['booking_detail']->service_master_code])->first(); 
            $ot_post_id = get_today_order_id('OTPOST','ot_charge_posts');
            ##########  insert data in ot charge
            $ins = new Ot_charge_post;
            $ins->ot_post_id = $ot_post_id;
            $ins->ot_grade = $postData['ot_grade'];
            $ins->ot_type = $postData['ot_type'];
            $ins->schedule_no = $results['booking_detail']->schedule_no;
            $ins->patient_type = $results['booking_detail']->patient_type;
            $ins->schedule_date = $results['booking_detail']->schedule_date;
            $ins->uhid = $results['booking_detail']->uhid;
            $ins->ipid_opid = $results['booking_detail']->ipid_opid;
            $ins->doa = $results['booking_detail']->doa;
            $ins->patient_name = $results['booking_detail']->patient_name;
            $ins->age_gender = $results['booking_detail']->age_gender;
            $ins->company_id = $results['booking_detail']->company_id;
            $ins->company_name = $results['booking_detail']->company_name;
            $ins->doctor_code = $results['booking_detail']->doctor_code;
            $ins->doctor_name = $results['booking_detail']->doctor_name;
            $ins->department_id = $results['booking_detail']->department_id;
            $ins->department_name = $results['booking_detail']->department_name;
            $ins->ward_id = $results['booking_detail']->ward_id;
            $ins->ward_name = $results['booking_detail']->ward_name;
            $ins->sub_ward_id = $results['booking_detail']->sub_ward_id;
            $ins->sub_ward_name = $results['booking_detail']->sub_ward_name;
            $ins->bed_id = $results['booking_detail']->bed_id;
            $ins->bed_name = $results['booking_detail']->bed_name;
            $ins->address = $results['booking_detail']->bed_name;
            $ins->balance = $results['booking_detail']->balance;
            $ins->date_of_operation = $postData['date_of_operation'];
            $ins->ot_type = $results['booking_detail']->ot_type_id;
            $ins->ot_type_name = $results['booking_detail']->ot_type_id;
            $ins->type_of_surgery = $results['booking_detail']->type_of_surgery;
            $ins->surgery = $results['booking_detail']->surgery;
            $ins->service_head_id = $results['booking_detail']->service_head_id;
            $ins->service_head_name = $results['booking_detail']->service_head_name;
            $ins->service_master_code = $results['booking_detail']->service_master_code;
            $ins->service_master_name = $results['booking_detail']->service_master_name;
            $ins->soc_service_charge = $results['booking_detail']->soc_service_charge;
            $ins->discount_type = $discount_type;
            $ins->discount_type_amount = $discount_type_amount;
            $ins->discount_amount = $discount_amt;
            $ins->anesthesia = $results['booking_detail']->anesthesia;
            $ins->anesthetist_doctor_code = $results['booking_detail']->anesthetist_doctor_code;
            $ins->equipment_id = $results['booking_detail']->equipment_id;
            $ins->start_time = $results['booking_detail']->start_time;
            $ins->end_time = $results['booking_detail']->end_time;
            $ins->assistant_surgon = $results['booking_detail']->assistant_surgon;
            $ins->scrub_nurse = $results['booking_detail']->scrub_nurse;
            $ins->circulatory_nurse = $results['booking_detail']->circulatory_nurse;
            $ins->ot_technician = $results['booking_detail']->ot_technician;
            $ins->ot_charge_master_id = $results['ot_charge']->charge_master_id;
            $ins->total_ot_charge_amt = $results['ot_charge']->total_amount;
            $ins->booking_type = $results['booking_detail']->booking_type;
            $ins->charge_post_type = $results['booking_detail']->request_booking_type;
            $ins->time_stamp = mt_rand(0000000000,9999999999);
            $ins->center_code = Auth()->User()->center_code;
            $ins->created_by_id = Auth()->User()->id;
            $ins->created_by_name = Auth()->User()->name;
            $ins->save();
            ##########  get ot charge cart data
            $get_ot_charge_carts = Ot_charge_master_cart::where(['charge_master_id'=>$results['ot_charge']->charge_master_id])->get();
            foreach($get_ot_charge_carts as $get_ot_charge_cart)
            {
                ##########  insert data in Ot_charge_post_cart table
                $dbIns = new Ot_charge_post_cart;
                $dbIns->ot_post_id = $ot_post_id;
                $dbIns->schedule_no = $results['booking_detail']->schedule_no;
                $dbIns->charge_master_id = $results['ot_charge']->charge_master_id;
                $dbIns->uhid = $results['booking_detail']->uhid;
                $dbIns->ipid_opid = $results['booking_detail']->ipid_opid;
                $dbIns->company_id = $get_ot_charge_cart->company_id;
                $dbIns->company_name = $get_ot_charge_cart->company_name;
                $dbIns->ward_id = $get_ot_charge_cart->ward_id;
                $dbIns->ward_name = $get_ot_charge_cart->ward_name;
                $dbIns->department_id = $results['booking_detail']->department_id;
                $dbIns->department_name = $results['booking_detail']->department_id;
                $dbIns->service_head_id = $get_ot_charge_cart->service_head_id;
                $dbIns->service_head_name = $get_ot_charge_cart->service_head_name;
                $dbIns->service_master_code = $get_ot_charge_cart->service_master_code;
                $dbIns->service_master_name = $get_ot_charge_cart->service_master_name;
                $dbIns->soc_service_charge = $get_ot_charge_cart->soc_service_charge;
                $dbIns->ot_service_head_code = $get_ot_charge_cart->ot_service_head_code;
                $dbIns->ot_service_head_name = $get_ot_charge_cart->ot_service_head_name;
                $dbIns->ot_service_code = $get_ot_charge_cart->ot_service_code;
                $dbIns->ot_service_name = $get_ot_charge_cart->ot_service_name;
                $dbIns->ot_service_charge_type = $get_ot_charge_cart->ot_service_charge_type;
                $dbIns->ot_service_charge_type_amount = $get_ot_charge_cart->ot_service_charge_type_amount;
                $dbIns->ot_service_charge_amount = $get_ot_charge_cart->ot_service_charge_amount;
                $dbIns->center_code = Auth()->User()->center_code;
                $dbIns->created_by_id = Auth()->User()->id;
                $dbIns->created_by_name = Auth()->User()->name;
                $dbIns->save();
            }
            ##########  update ot rquest booking
            Ot_request_ot_booking::where(['id'=>$charge_id,'time_stamp'=>$timestamps])->update(['status'=>2]);
            return redirect('ot/transaction/ot-charge')->with('success','OT Post Successfully.');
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
            //////////  form validation //////////
            $request->validate([
                'remarks'  => 'required|string',
                'request_row_id'  => 'required',
            ]);
            $row = Ot_request_ot_booking::where(['status'=>1,'id'=>$post_data['request_row_id']])->first();
            if($row)
            {
                $data['cancelled_by_id'] = Auth()->User()->id;
                $data['cancelled_by_name'] = Auth()->User()->name;
                $data['remarks'] = $post_data['remarks'];
                $data['cancellation_date'] = time();
                $data['status'] = 3;
                Ot_request_ot_booking::where(['status'=>1,'id'=>$post_data['request_row_id']])->update($data);
                return redirect()->back()->with('success','OT Booking Cancelled Successfully.');
            }
        }
    }
}
