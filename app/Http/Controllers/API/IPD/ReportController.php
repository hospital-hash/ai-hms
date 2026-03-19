<?php

namespace App\Http\Controllers\API\IPD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\IPD\{
    IPD_Consultation,
};
use App\Models\OPD\{
    OPD_Consultation
};
use DB;

error_reporting(0);
class ReportController extends Controller
{
    function test_api()
    {
        echo "hello";
    }

    function current_ipd()
    {
        $data = IPD_Consultation::select('member_code as uhid','patient_full_name as patientName','gender','age','mobile','local_address','created_at')->where(['status'=>1])->get()->toArray();
        return response()->json(['data'=>$data]);
    }
    function ipd_discharge()
    {
        $data = IPD_Consultation::select('member_code as uhid','patient_full_name as patientName','gender','age','mobile','local_address','created_at')->where(['status'=>3])->get()->toArray();
        return response()->json(['data'=>$data]);
    }
    function patient_information_with_module(Request $request)
    {
        $client_id =  nmc_client_details()['client_id'];
        $secret_key =  nmc_client_details()['secret_key'];
        $hfidABDM =  nmc_client_details()['hfidABDM'];
        $getData = $_SERVER;
        $headerHfid =$_SERVER['HTTP_HFIDABDM'];
        $header_to_date =$_SERVER['HTTP_TODATE'];
        $header_from_date =$_SERVER['HTTP_FROMDATE'];
        // echo $headerHfid; die();
        if($hfidABDM==$headerHfid)
        {
            $from_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-',$header_from_date)));
            $to_date = date("Y-m-d H:i:s", strtotime(str_replace('/', '-',$header_to_date))); 
            
            $results = DB::table('hospital_service_transactions')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();
            $opdData = [];
            $ipdData = [];
            $opd_consulatation = 0;
            $ipd_consulatation = 0;
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    if(@$result->transaction_for=='OPD Consultation')
                    {
                        if($result->consultation_type_id==1 || $result->consultation_type_id==3 || $result->consultation_type_id==4)
                        {
                            $transaction_type =0;
                            if($result->consultation_type_id==1)
                            {
                                $transaction_type = 0;
                            }
                            if($result->consultation_type_id==3)
                            {
                                $transaction_type = 3;
                            }
                            if($result->consultation_type_id==4)
                            {
                                $transaction_type = 2;
                            }
                            $opd_consulatation++;
                            $opd_year_of_birth = $result->age; //date('Y') - substr($result->year,0,2);
                            $opdUhid = substr(str_replace('/', '',$result->uhid_wpid),4,10);
                            $opd_datetime_of_transaction= date('d/m/Y', strtotime($result->created_at)).substr($result->created_at,10,20);
                            $opdData[] = array(
                                "patient_name"=> "$result->first_name $result->middle_name $result->last_name",
                                // "visit_id" =>"$result->ipid_opid",
                                "patient_age" =>"$opd_year_of_birth",
                                "address"=>"$result->address",
                                "patient_abha_id"=>'',
                                "patient_identification_proof"=>"$result->id_type_name",
                                "patient_identification_number"=>"$result->id_type_no",
                                "patient_mobile_number"=>"$result->mobile_no",
                                "transaction_type"=>"$transaction_type",
                                "uhid_number"=>"$opdUhid",
                                "department_visited_name"=>@"$result->department_name",
                                "department_visited_code"=>@"$result->department_id",
                                "datetime_of_transaction"=>"$opd_datetime_of_transaction",//$result->created_at,
                            );
                        }
                    }
                    if(@$result->transaction_for=='IPD Admission')
                    {
                        $ipd_transaction_type = 1;
                        if($result->status==1)
                        {
                            $ipd_transaction_type = 1;
                        }
                        if($result->Status==3)
                        {
                            $ipd_transaction_type = 2;
                        }
                        $ipd_consulatation++;
                        $ipd_year_of_birth = $result->age;//date("Y") - substr($result->year,0,2);
                        $ipdUhid = substr(str_replace('/', '',$result->uhid_wpid),4,10);
                        $ipd_datetime_of_transaction = date("d/m/Y", strtotime($result->created_at)).substr($result->created_at,10,20);
                        $ipdData[] = array(
                            "patient_name"=> "$result->first_name $result->middle_name $result->last_name",
                            // "visit_id" =>"$result->ipid_opid",
                            "year_of_birth" => "$ipd_year_of_birth",
                            "address"=>"$result->address",
                            "patient_abha_id"=>"",
                            "patient_identification_proof"=>"$result->id_type_name",
                            "patient_identification_number"=>"$result->id_type_no",
                            "patient_mobile_number"=>"$result->mobile_no",
                            "transaction_type"=>"$ipd_transaction_type",
                            "uhid_number"=>"$ipdUhid",
                            "department_visited_name"=>@"$result->department_name",
                            "department_visited_code"=>@"$result->department_id",
                            "datetime_of_transaction"=>"$ipd_datetime_of_transaction",
                        );
                    }
                }
                $current_timestamp = date('d/m/Y h:i:sa');
                $metadata = array(
                        "code"=> "200",
                        "message"=> "transaction successful",
                        "timestamp"=> "$current_timestamp",
                        "version"=> "1.0.0"
                        );
                        $txn_id = mt_rand(00000000,9999999999).time();
                $resultData = array(
                        array(
                        // "txn_id"=>"$txn_id",
                        "from_date"=>"$header_from_date",
                        "to_date"=>"$header_to_date",
                        "hf_id_hmis"=>"080",
                        "hf_id_abdm"=>"IN0910029740",
                        "health_facility_name"=>"UNITED INSTITUTE OF MEDICAL SCIENCES",
                        "module_wise_kpi"=> array(
                            array(
                                "module_code"=> "01",
                                "module_name"=> "OPD",
                                "hmis_code"=> "080",
                                "opd_count"=>"$opd_consulatation",
                                "patient_details"=>$opdData,
                            ),
                            array(
                                "module_code"=> "02",
                                "module_name"=> "IPD",
                                "hmis_code"=> "080",
                                "ipd_count"=>"$ipd_consulatation",
                                "patient_details"=> $ipdData,
                            )
                        )
                    ),
                );
            }
            else
            {
                $metadata = array(
                    "code"=> "204",
                    "message"=> "data not available for the requested duration",
                    "timestamp"=> "date('d/m/Y h:i:sa')",
                    "version"=> "1.0.0"
                    );
                $resultData = array();
            }
            
        }
        else
        {
            $metadata = array(
                "code"=> 201,
                "message"=> "Invalid ABDM Health facility Id",
                "timestamp"=> date("d/m/Y h:i:sa"),
                "version"=> "1.0.0"
                );
            $resultData = array();
        }
        
        $data = ['metadata'=>$metadata,'result'=>$resultData];
        // echo "<pre>";print_r($data);
        return response()->json($data);
        


    }
    function patient_information_with_module_for_testing(Request $request)
    {
        $client_id =  nmc_client_details()['client_id'];
        $secret_key =  nmc_client_details()['secret_key'];
        $hfidABDM =  nmc_client_details()['hfidABDM'];
        $getData = $request->all();
        
        if(true)
        {
            $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
            $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d"))); 

            $results = DB::table('hospital_service_transactions')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();
            $opdData = [];
            $ipdData = [];
            $opd_consulatation = 0;
            $ipd_consulatation = 0;
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    if(@$result->transaction_for=='OPD Consultation')
                    {
                        $opd_consulatation++;
                        $opdData[] = array(
                            "patient_name"=> $result->first_name.' '.$result->middle_name.' '.$result->last_name,
                            "visit_id" =>$result->ipid_opid,
                            "year_of_birth" =>$result->age,
                            "address"=>$result->address,
                            "patient_abha_id"=>'',
                            "patient_identification_proof"=>$result->id_type_name,
                            "patient_identification_number"=>$result->id_type_no,
                            "patient_mobile_number"=>$result->mobile_no,
                            "transaction_type"=>$result->consultation_type_name,
                            "uhid_number"=>$result->uhid_wpid,
                            "department_visited_name"=>@$result->department_name,
                            "department_visited_code"=>@$result->department_id,
                            "datetime_of_transaction"=>$result->created_at,
                        );
                    }
                    if(@$result->transaction_for=='IPD Admission')
                    {
                        $ipd_consulatation++;
                        $ipdData[] = array(
                            "patient_name"=> $result->first_name.' '.$result->middle_name.' '.$result->last_name,
                            "visit_id" =>$result->ipid_opid,
                            "year_of_birth" =>$result->age,
                            "address"=>$result->address,
                            "patient_abha_id"=>'',
                            "patient_identification_proof"=>$result->id_type_name,
                            "patient_identification_number"=>$result->id_type_no,
                            "patient_mobile_number"=>$result->mobile_no,
                            "transaction_type"=>$result->consultation_type_name,
                            "uhid_number"=>$result->uhid_wpid,
                            "department_visited_name"=>@$result->department_name,
                            "department_visited_code"=>@$result->department_id,
                            "datetime_of_transaction"=>$result->created_at,
                        );
                    }
                }
                $metadata = array(
                        "code"=> 200,
                        "message"=> "transaction successful",
                        "timestamp"=> date("Y-m-d h:i:sa"),
                        "version"=> "1.0.0"
                        );
                $resultData = array(
                    "txn_id"=>mt_rand(00000000,9999999999).time(),
                    "from_date"=>$from_date,
                    "to_date"=>$to_date,
                    "hf_id_hmis"=>"080",
                    "hf_id_abdm"=>"IN0910029740",
                    "health_facility_name"=>"UNITED INSTITUTE OF MEDICAL SCIENCES",
                    "module_wise_kpi"=> array(
                        array(
                            "module_code"=> 01,
                            "module_name"=> "OPD",
                            "hmis_code"=> "080",
                            "opd_count"=>$opd_consulatation,
                            "patient_details"=>$opdData,
                        ),
                        array(
                            "module_code"=> 02,
                            "module_name"=> "IPD",
                            "hmis_code"=> "080",
                            "ipd_count"=>$ipd_consulatation,
                            "patient_details"=> $ipdData,
                        )
                    ),
                );
            }
            else
            {
                $metadata = array(
                    "code"=> 201,
                    "message"=> "data not available for the requested duration",
                    "timestamp"=> date("Y-m-d h:i:sa"),
                    "version"=> "1.0.0"
                    );
                $resultData = array();
            }
            
        }
        else
        {
            $metadata = array(
                "code"=> 201,
                "message"=> "Invalid ABDM Health facility Id",
                "timestamp"=> date("Y-m-d h:i:sa"),
                "version"=> "1.0.0"
                );
            $resultData = array();
        }
        
        $data = ['metadata'=>$metadata,'result'=>$resultData];
        // echo "<pre>";print_r($data);
        return response()->json($data);
        


    }
    function old_patient_information_with_module_for_testing(Request $request)
    {
        $client_id =  nmc_client_details()['client_id'];
        $secret_key =  nmc_client_details()['secret_key'];
        $hfidABDM =  nmc_client_details()['hfidABDM'];
        $getData = $request->all();
        
        if(true)
        {
            // echo $getData['fromDate'];
            $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
            $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d"))); 

            $opd_consulatation = OPD_Consultation::select('receipt_no','member_code as uhid','op_id','first_name','middle_name','last_name','consultation_id','consultation_fee','payable_amt','fee_discount','paid_amount','local_address','pending_amount','payment_mode','created_at','department_id')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();
            
            $ipd_consulatation = IPD_Consultation::select('ip_id','member_code as uhid','patient_full_name as patientName','gender','age','mobile','local_address','created_at','department_id','department_name','patient_type')->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get()->toArray();

            $results = array_merge($opd_consulatation, $ipd_consulatation);
            $opdData = [];
            $ipdData = [];
            echo count($results);
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    if(@$result['op_id']==true)
                    {
                        $opdData[] = array(
                            "patient_name"=> $result['first_name'].' '.$result['middle_name'].' '.$result['last_name'],
                            "visit_id" =>$result['op_id'],
                            "year_of_birth" =>get_patient_by_patient_code($result['uhid'])->age,
                            "address"=>$result['local_address'],
                            "patient_abha_id"=>'',
                            "patient_identification_proof"=>get_patient_by_patient_code($result['uhid'])->id_type,
                            "patient_identification_number"=>get_patient_by_patient_code($result['uhid'])->id_number,
                            "patient_mobile_number"=>$result['mobile'],
                            "transaction_type"=>get_consultation_type($result['consultation_id'])->name,
                            "uhid_number"=>$result['uhid'],
                            "department_visited_name"=>get_hospital_sub_department_by_id(@$result['department_id'])->name,
                            "department_visited_code"=>@$result['department_id'],
                            "datetime_of_transaction"=>$result['created_at'],
                        );
                    }
                    if($result['ip_id']==true)
                    {
                        $ipdData[] = array(
                            "patient_name"=> get_patient_by_patient_code($result['uhid'])->first_name.' '.get_patient_by_patient_code($result['uhid'])->middle_name.' '.get_patient_by_patient_code($result['uhid'])->last_name,
                            "visit_id" =>$result['ip_id'],
                            "year_of_birth" =>get_patient_by_patient_code($result['uhid'])->age,
                            "address"=>$result['local_address'],
                            "patient_abha_id"=>'',
                            "patient_identification_proof"=>get_patient_by_patient_code($result['uhid'])->id_type,
                            "patient_identification_number"=>get_patient_by_patient_code($result['uhid'])->id_number,
                            "patient_mobile_number"=>$result['mobile'],
                            "transaction_type"=> get_ipd_patient_types_row_by_id($result['patient_type'])->name,
                            "uhid_number"=>$result['uhid'],
                            "department_visited_name"=>@$result['department_name'],
                            "department_visited_code"=>@$result['department_id'],
                            "datetime_of_transaction"=>$result['created_at'],
                        );
                    }
                }
                // dd($ipdData);
                $metadata = array(
                        "code"=> 200,
                        "message"=> "transaction successful",
                        "timestamp"=> date("Y-m-d h:i:sa"),
                        "version"=> "1.0.0"
                        );
                $resultData = array(
                    "txn_id"=>mt_rand(00000000,9999999999).time(),
                    "from_date"=>$from_date,
                    "to_date"=>$to_date,
                    "hf_id_hmis"=>"080",
                    "hf_id_abdm"=>"IN0910029740",
                    "health_facility_name"=>"UNITED INSTITUTE OF MEDICAL SCIENCES",
                    "module_wise_kpi"=> array(
                        array(
                            "module_code"=> 01,
                            "module_name"=> "OPD",
                            "hmis_code"=> "080",
                            "opd_count"=>count($opd_consulatation),
                            "patient_details"=>$opdData,
                        ),
                        array(
                            "module_code"=> 02,
                            "module_name"=> "IPD",
                            "hmis_code"=> "080",
                            "ipd_count"=>count($ipd_consulatation),
                            "patient_details"=> $ipdData,
                        )
                    ),
                );
            }
            else
            {
                $metadata = array(
                    "code"=> 201,
                    "message"=> "data not available for the requested duration",
                    "timestamp"=> date("Y-m-d h:i:sa"),
                    "version"=> "1.0.0"
                    );
                $resultData = array();
            }
            
        }
        else
        {
            $metadata = array(
                "code"=> 201,
                "message"=> "Invalid ABDM Health facility Id",
                "timestamp"=> date("Y-m-d h:i:sa"),
                "version"=> "1.0.0"
                );
            $resultData = array();
        }
        
        $data = ['metadata'=>$metadata,'result'=>$resultData];
        // echo "<pre>";print_r($data);
        return response()->json($data);
        


    }
}
