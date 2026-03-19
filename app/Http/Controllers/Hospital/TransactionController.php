<?php

namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hospital\{
    Hospital_token,
    Hospital_room_master
};
use DB;
use Illuminate\Support\Str;

error_reporting(0);
class TransactionController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
        $this->current_from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $this->current_to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $this->uuid = Str::uuid()->toString();
    }
    // function manage_hospital_token(Request $request,$type)
    // {
    //     $page_data = get_current_page_data();
    //     $query = DB::table('hospital_tokens as ht');
    //     if($type=='DiagnosticService' || $type=='DiagnosticPackage')
    //     {
    //         $query = $query->select('ht.id as ht_id','ht.uid as ht_uuid','token_no','ht.uhid as ht_uhid','ht.ipid_opid as ht_ipid_opid','room_id','ht.status as ht_status','room_id','assign_no','service_head_id');
    //         $query = $query->join('diagnostic_radiology_reception_carts as drcc','ht.cart_order_id','=','drcc.service_order_id');
    //     }
    //     // $page_data['results'] = $query->where(['ht.token_for'=>$type])->whereIn('ht.status',[0,1,2])->whereBetween('ht.created_at',[$this->current_from_date,$this->current_to_date])->get();
    //     $page_data['results'] = $query->whereIn('ht.token_for',['DiagnosticService','DiagnosticPackage'])->where('ht.created_at','>','2024-06-25 00:00:00')->whereIn('ht.status',[0,1,2])->get();
    //     return view('hospital/transaction/manage_hospital_token',['type'=>$type,'page_data'=>$page_data]);
    // }
    function manage_hospital_token(Request $request, $type)
    {
        $page_data = get_current_page_data();

        // 1. Start with the *base* table and apply ALL filters FIRST
        $query = DB::table('hospital_tokens as ht')
            ->select([
                'ht.id          as ht_id',
                'ht.uid         as ht_uuid',
                'ht.token_no',
                'ht.uhid       as ht_uhid',
                'ht.ipid_opid  as ht_ipid_opid',
                'ht.room_id',
                'ht.status      as ht_status',
                'ht.assign_no',
                'service_head_id',
            ])
            
            ->where('ht.created_at', '>', '2025-10-30 00:00:00')
            ->whereIn('ht.token_for', ['DiagnosticService', 'DiagnosticPackage'])
            ->whereIn('ht.status', [0, 1, 2]);

        // 2. Join **only when required** – after the filters have already reduced the row set
        if (in_array($type, ['DiagnosticService', 'DiagnosticPackage'])) {
            $query->join(
                'diagnostic_radiology_reception_carts as drcc',
                'ht.cart_order_id',
                '=',
                'drcc.service_order_id'
            );
        }

        // 3. Keep .get() – you asked for the whole result
        $page_data['results'] = $query->get();
        return view('hospital/transaction/manage_hospital_token', [
            'type'      => $type,
            'page_data' => $page_data,
        ]);
    }
    function manage_hospital_token_assign_appt(Request $request,$type)
    {
        $page_data = get_current_page_data();
        if($request->post())
        {
            if($request->submit=='assign')
            {
                $request->validate([
                    'submit'  => 'required',
                    'assign_no'  => 'required',
                    'room_no'  => 'required',
                ]);
            }
            $page_data['assignRow'] = Hospital_token::where(['uid'=>$request->uuid,'status'=>1])->first();
            $page_data['assignRowUpdate'] = Hospital_token::where(['uid'=>$request->uuid,'status'=>2])->first();
            
            
            if($page_data['assignRow'] && $request->submit=='assign')
            {
                $patient_type = (substr($page_data['assignRow']['ipid_opid'],0,4)=='IPID') ? 'ipd' : 'opd';
                $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($page_data['assignRow']['ipid_opid'],$patient_type);
                $upDataFirst['assign_no'] = $request->assign_no;
                $upDataFirst['departemnt_id'] = $opdConslt['department_id'];
                $upDataFirst['doctor_code'] = $opdConslt['doctor_code'];
                $upDataFirst['room_id'] = $request->room_no;
                $upDataFirst['assign_by_id'] =  Auth()->User()->id;
                $upDataFirst['assign_by_name'] =  Auth()->User()->name;
                $upDataFirst['assign_time_stamps'] =  time();
                $upDataFirst['status']=2;
                Hospital_token::where(['uid'=>$request->uuid,'status'=>1])->update($upDataFirst);
                ##### variable for return respone
                $response_status = "success"; 
                $response_message = 'Token Appt number Assign Successfully.';
                ##### variable for update hospital room status
                $room_id = $request->room_no;
                $room_status = 3;
            }
            if($page_data['assignRowUpdate'] && $request->submit=='assign')
            {
                $patient_type = (substr($page_data['assignRowUpdate']['ipid_opid'],0,4)=='IPID') ? 'ipd' : 'opd';
                $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($page_data['assignRowUpdate']['ipid_opid'],$patient_type);
                $upData['assign_no'] = $request->assign_no;
                $upData['departemnt_id'] = $opdConslt['department_id'];
                $upData['doctor_code'] = $opdConslt['doctor_code'];
                $upData['room_id'] = $request->room_no;
                $upData['assign_by_id'] =  Auth()->User()->id;
                $upData['assign_by_name'] =  Auth()->User()->name;
                $upData['assign_time_stamps'] =  time();
                $upData['status']=2;
                Hospital_room_master::where(['id'=>$page_data['assignRowUpdate']['room_id']])->update(['status'=>1]);
                Hospital_token::where(['uid'=>$request->uuid,'status'=>2])->update($upData);
                ##### variable for return respone
                $response_status = "success"; 
                $response_message = 'Token Appt Data Update Successfully.';
                ##### variable for update hospital room status
                $room_id = $request->room_no;
                $room_status = 3;
            }
            if($page_data['assignRowUpdate'] && $request->submit=='complete')
            {
                $patient_type = (substr($page_data['assignRowUpdate']['ipid_opid'],0,4)=='IPID') ? 'ipd' : 'opd';
                $opdConslt = get_opd_consultations_ipd_consultation_by_id_by_type($page_data['assignRowUpdate']['ipid_opid'],$patient_type);
                $upCompData['completed_by_id'] =  Auth()->User()->id;
                $upCompData['completed_by_name'] =  Auth()->User()->name;
                $upCompData['completed_time_stamps'] =  time();
                $upCompData['status']=3;
                Hospital_token::where(['uid'=>$request->uuid,'status'=>2])->update($upCompData);
                ##### variable for return respone
                $response_status = "success"; 
                $response_message = 'Appointment Completed.';
                ##### variable for update hospital room status
                $room_id = $page_data['assignRowUpdate']['room_id'];
                $room_status = 1;
            }
            
            Hospital_room_master::where(['id'=>$room_id])->update(['status'=>$room_status]);
            
            return redirect()->back()->with($response_status,$response_message);
            
        }
        
    }
    function manage_hospital_patient_token_appointments(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Hospital_token::where(['status'=>2])->whereIn('token_for',['DiagnosticService','DiagnosticPackage'])->whereBetween('created_at',[$this->current_from_date,$this->current_to_date])->orderBy('assign_no')->get();
        $page_data['pending_results'] = Hospital_token::where(['status'=>1])->whereIn('token_for',['DiagnosticService','DiagnosticPackage'])->whereBetween('created_at',[$this->current_from_date,$this->current_to_date])->orderBy('assign_no')->get();
        return view('hospital/transaction/manage_hospital_patient_token_appointments',['type'=>$type,'page_data'=>$page_data]);
    }

}
