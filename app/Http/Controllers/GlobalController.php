<?php

namespace App\Http\Controllers;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;
use DB;
error_reporting(0);
class GlobalController extends Controller
{
    function get_ipid_patient_on_key_up(Request $request)
    {
        $post_data = $request->all();
        if($post_data['company_condition']=='TPA')
        {
            $query = DB::table('ipd_consultations')
            ->join('genders','ipd_consultations.gender','=','genders.id')
            ->join('sub_wards','ipd_consultations.sub_ward_id','=','sub_wards.id')
            ->join('tpa_masters','ipd_consultations.company_id','=','tpa_masters.id')
            ->select('ip_id','member_code','patient_full_name','mobile','gender','age','company_name','department_name','doctor_id','bed_name','sub_ward_id','genders.name as gender_name','ipd_consultations.created_at as admission_date','sub_wards.name as sub_ward_name','ipd_consultations.updated_at as discharge_date','abha_id')
            ->where(['ip_id'=>$post_data['ipid'],'tpa_masters.type'=>1])
            ->first();
            $ipd_bill_transactions =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($query->ip_id,$query->member_code);
            if($query==true)
            {
                $response = [
                    'status'=>200,
                    'data'=>$query,
                    'ipd_bill_transactions'=>$ipd_bill_transactions,
                    'msg'=>'<span style="color:blue;">Patient Matched</span>',
                ];
            }
            else
            {
                $response = [
                    'status'=>201,
                    'data'=>'',
                    'msg'=>'<span style="color:red;">Patient Not Matched in TPA Company</span>',
                ];
            }
        }
        else
        {
            $query = DB::table('ipd_consultations')
                ->join('genders','ipd_consultations.gender','=','genders.id')
                ->join('sub_wards','ipd_consultations.sub_ward_id','=','sub_wards.id')
                ->select('ip_id','member_code','patient_full_name','mobile','gender','age','company_name','department_name','doctor_id','bed_name','sub_ward_id','genders.name as gender_name','ipd_consultations.created_at as admission_date','sub_wards.name as sub_ward_name','ipd_consultations.updated_at as discharge_date','abha_id')
                ->where(['ip_id'=>$post_data['ipid']])
                ->first();
            $ipd_bill_transactions =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($query->ip_id,$query->member_code);
            if($query==true)
            {
                $response = [
                    'status'=>200,
                    'data'=>$query,
                    'ipd_bill_transactions'=>$ipd_bill_transactions,
                    'msg'=>'<span style="color:blue;">Patient Matched</span>',
                ];
            }
            else
            {
                $response = [
                    'status'=>201,
                    'data'=>'',
                    'msg'=>'<span style="color:red;">Patient Not Matched</span>',
                ];
            }
        }
        
        
        return json_encode($response);
    }
}
