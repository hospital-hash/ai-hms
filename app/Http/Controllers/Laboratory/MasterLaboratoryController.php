<?php

namespace App\Http\Controllers\Laboratory;

use App\Http\Controllers\Controller;
use App\Models\Request_sample_collection;
use App\Models\Laboratory\Lab_sample_type;
use App\Models\Laboratory\Lab_sample_collection;
use App\Models\Laboratory\Lab_sample_collection_cart;
use App\Models\Laboratory\Lab_laboratory;
use App\Models\Laboratory\Lab_unit;
use App\Models\OPD\OPD_Service_cart;
use App\Models\IPD\IPD_service_cart;



use DB;

class MasterLaboratoryController extends Controller
{
    function get_service_head_for_lab()
    {
        $link_service = DB::table('link_modules')->where('name','Lab')->first();
        return DB::table('service_heads')->where('link_services',$link_service->id)->get();
    }
    static function get_sample_row($id)
    {
        return Request_sample_collection::where('id',$id)->orderBy('id','DESC')->first();
    }
    static function get_sample_row_by_request_id($request_id)
    {
        return Request_sample_collection::where(['request_id'=>$request_id,'status'=>0])->orderBy('id','DESC')->first();
    }
    static function get_results_status_true($table_name)
    {
        return DB::table($table_name)->where('status',1)->get();
    }
    static function get_lab_sample_collection_row_by_receipt_no($receipt_no,$request_id="")
    {
        if($request_id)
        {
            return Lab_sample_collection::where(['receipt_no'=>$receipt_no,'request_id'=>$request_id])->first(); 
        }
        else
        {
            return Lab_sample_collection::where(['receipt_no'=>$receipt_no])->first();
        }
    }
    static function get_lab_sample_type_by_id($id)
    {
        return Lab_sample_type::where('id',$id)->first();
    }
    static function get_lab_laboratory_by_id($id)
    {
        return Lab_laboratory::where('id',$id)->first();
    }
    function update_hospital_service_cart_row($service_type,$receipt_no,$service_order_id,$hospital_service_status,$service_mode='service')
    {
        $service_status['status'] = $hospital_service_status;
        if($service_type=='OPD')
        {
            if($service_mode=='service')
            {
                ########## if opd collection done successfully update opd service cart
                OPD_Service_cart::where(['receipt_no'=>$receipt_no,'order_id'=>$service_order_id])->update($service_status);
            }
            if($service_mode=='package')
            {
                DB::table('opd_package_carts')->where(['receipt_no'=>$receipt_no,'order_id'=>$service_order_id])->update($service_status);
            }

        }
        if($service_type=='IPD')
        {
        ########## if ipd collection done successfully update ipd service cart 
            IPD_service_cart::where(['receipt_no'=>$receipt_no,'order_id'=>$service_order_id])->update($service_status);
        }
    }
    function update_sample_collection_cart_row($collection_order_id,$cart_collection_sample_id,$lab_sample_cart_status)
    {
        Lab_sample_collection_cart::where(['collection_order_id'=>$collection_order_id,'collection_sample_id'=>$cart_collection_sample_id])->update(['status'=>$lab_sample_cart_status]);
    }
    function update_request_sample_collection_row($request_number,$service_receipt_no,$request_sample_status)
    {
        Request_sample_collection::where(['request_id'=>$request_number,'receipt_no'=>$service_receipt_no])->update(['status'=>$request_sample_status]);
    }
    function update_lab_sample_collection_row($request_number,$service_receipt_no,$collection_sample_id,$sample_collection_status)
    {
        Lab_sample_collection::where(['receipt_no'=>$service_receipt_no,'collection_sample_id'=>$collection_sample_id,'request_id'=>$request_number])->update(['status'=>$sample_collection_status]);
    }
    ##########  call api for laboratory ##########
    static function get_lab_archive_data($data,$ApiUrl)
    {
        $email = 'umc@gmail.com'; $password = 'Umc@123';

        ########## get token useing email & password
        $credientialData = [
            'email' => $email,
            'password'=> $password,
        ];
        $Authurl = "https://archive.hospicares.in/api/client/login";
        $ch = curl_init($Authurl);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($credientialData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL,$Authurl);
        
        $result=curl_exec($ch);
        curl_close($ch);
        $json_data = json_decode($result, true);
        ##########  return response token
        $token = $json_data['token'];
        
        ########## send data with url api
        $postData = json_encode($data);
        
      
        $api_key = '4A4FQ9Y-N57MV3V-MQ8ZHED-20J8C09';
        $headers = array(
        "accept: application/json",
        "Authorization: Bearer $token",
        "Content-Type: application/json"
        );
        
        $url = "https://archive.hospicares.in/api/client/laboratory/".$ApiUrl;
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL,$url);
        
        $result=curl_exec($ch);
        curl_close($ch);
        $response_data = json_decode($result, true);
        // echo $result;
        // echo "<pre>";print_r($response_data);
        // die();
        return @$response_data['data'];
        
        
    }
    static function check_lab_search_date($from_date,$to_date)
    {
        $condition_date = date("Y-m-d 00:00:00", strtotime('31-12-2023'));
        if($from_date<=$condition_date)
        {
            return "success";
        }
        else
        {
            return "failed";
        }
        // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
        // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
    }
}
