<?php

namespace App\Http\Controllers\IPD;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\HR_Payroll\Hospital_sub_department;
use App\Models\User;
use App\Models\Bed_master;
use App\Models\Admin\TPA_Master;
use App\Models\IPD\IPD_service;
use App\Models\IPD\IPD_service_cart;
use App\Models\IPD\IPD_Consultation;
use App\Models\Pharmacy\{
    Ph_intra_store_issue_to_patient_session_cart,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_issue_to_patient
};
use DB;
error_reporting(0);
class MasterIPDController extends Controller
{
    function update_bed_master($bed_id, $update_data)
    {
        Bed_master::where('id',$bed_id)->update($update_data);
    }
    function get_hospital_sub_department()
    {
        return Hospital_sub_department::where('status',1)->get();
    }
    function get_tpa_masters()
    {
        return TPA_Master::where('status',1)->get();
    }
    function get_ipd_service_cart_row_by_order_id($order_id)
    {
        return IPD_service_cart::where(['order_id'=>$order_id])->first();
    }
    function get_ipd_service_cart_results_by_receipt_no($receipt_no)
    {
        return IPD_service_cart::where(['receipt_no'=>$receipt_no])->get();
    }
    function get_ipd_consultation_row_by_ipid_uhid($ipid, $uhid)
    {
        return IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->first();
    }
    function get_ipd_services_by_ipid_uhid($ipid, $uhid)
    {
        return IPD_service::where(['ipid'=>$ipid,'uhid'=>$uhid])->get();
    }
    function update_ipd_consultation($ipid, $uhid, $update_data)
    {
        return IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->update($update_data);
    }
    function get_ipd_pharmacy_issue_to_patient_cart_by_ipid_uhid($ipid, $uhid)
    {
        return Ph_intra_store_issue_to_patient_cart::where(['ip_id'=>$ipid, 'uh_id'=>$uhid])->get();
    }
    static function get_admitted_patient_by_user_type()
    {
        return IPD_Consultation::where(['status'=>1,'consultation_type'=>Auth()->User()->user_type])->orderBy('id','DESC')->paginate(5000);
    }
    function get_sub_ward_by_department_id(Request $request)
    {
        $results = DB::table('sub_wards')->where(['department_id'=>$request->get('department_id'),'status'=>1])->get();
        if($results)
        {
            $output .= '<option value="">~~ Select Ward ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->name.'</option>';
            }
            echo $output;
        } 
    }
}
