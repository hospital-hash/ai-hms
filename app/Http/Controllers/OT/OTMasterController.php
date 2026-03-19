<?php

namespace App\Http\Controllers\OT;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\IPD\{
    IPD_Consultation,
};

error_reporting(0);
class OTMasterController extends Controller
{
    function get_soc_service_master_by_service_head_id(Request $request)
    {
        $data = $request->all();
        // $service_head = DB::table('service_heads')->where(['id'=>$data['ot_service_head_id']])->first();
        $results = DB::table('service_masters')->where('service_head_id',$data['service_head_id'])->get();
        
        if($results)
        {
            $output = '<option value="">~~ Select One ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->service_name.'</optio>';
            }
            echo $output;
        } 
    }
    function get_soc_service_charge($company_id, $service_head_id, $service_master_id, $ward_id)
    {
        return DB::table('soc_services')->where(['company_id'=>$company_id,'service_head_id'=>$service_head_id,'service_master_id'=>$service_master_id,'ward_id'=>$ward_id])->whereIn('billing_head_id',[4,5])->first();
    }
    function get_opid_ipid_patient_detail_by_patient_type(Request $request)
    {
        $data = $request->all();
        if($data['patient_type']=='ipd')
        {
            $result_row = get_ipd_consultations_by_id($data['opid_ipid']);
            $ward_name = @get_sub_ward_by_id($result_row->sub_ward_id)->name;
            $bed_name = @$result_row->bed_name;
            $patient_name = @$result_row->first_name.' '.@$result_row->middle_name.' '.@$result_row->last_name;
            $ipdPackage = IPD_Consultation::with('tpaPackageCarts')
                            ->whereHas('tpaPackageCarts', function ($query) {
                                $query->where('status', '=', 1);
                            })
                            ->where(['ip_id'=>$data['opid_ipid']])->first();
            $packageStatus = ($ipdPackage) ? 0 : 1;
        }
        if($data['patient_type']=='opd')
        {
            $result_row = get_opd_consultation_row_by_opid($data['opid_ipid']);
            $ward_name = 'OPD Ward';
            $bed_name = '';
            $patient_name = @$result_row->first_name.' '.@$result_row->middle_name.' '.@$result_row->last_name;
        }
        $response = [
            'doa' => @$result_row->created_at,
            'patient_name'=> $patient_name,
            'age' => @$result_row->age,
            'company_name'=> @$result_row->company_name,
            'doctor_name'=> @get_member_by_code($result_row->doctor_id)->first_name.' '.@get_member_by_code($result_row->doctor_id)->middle_name.' '.@get_member_by_code($result_row->doctor_id)->last_name,
            'department_name' => @$result_row->department_name,
            'patient_address' => @get_patient_by_patient_code($result_row->member_code)->local_address,
            'ward_name' => $ward_name,
            'bed_name'=> $bed_name,
            'uhid' => $result_row->member_code,
            'packageStatus'=>$packageStatus
        ];
        return json_encode($response);
    }
    function ot_anesthesia_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            if (!$request->session()->has('anesthesia_data')) 
            {
                $anesthesia_data = array();
                array_push($anesthesia_data, [
                    'anesthesia' => $post_data['anesthesia'],
                ]);
                $request->session()->put('anesthesia_data', $anesthesia_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $anesthesia_data = $request->session()->get('anesthesia_data');
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($anesthesia_data); $index++) {
                    if ($anesthesia_data[$index]['anesthesia'] == $post_data['anesthesia']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($anesthesia_data, [
                        'anesthesia' => $post_data['anesthesia'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('anesthesia_data', $anesthesia_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $anesthesia_data = $request->session()->get('anesthesia_data');
            $index = $post_data['remove_key'];
            unset($anesthesia_data[$index]);
            $request->session()->put('anesthesia_data', $anesthesia_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
    function ot_anesthesist_doctor_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            // print_r($post_data); die();
            if (!$request->session()->has('anesthesist_doctor_code_data')) 
            {
                $anesthesist_doctor_code_data = array();
                array_push($anesthesist_doctor_code_data, [
                    'anesthesist_doctor_code' => $post_data['anesthesist_doctor_code'],
                ]);
                $request->session()->put('anesthesist_doctor_code_data', $anesthesist_doctor_code_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $anesthesist_doctor_code_data = $request->session()->get('anesthesist_doctor_code_data');
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($anesthesist_doctor_code_data); $index++) {
                    if ($anesthesist_doctor_code_data[$index]['anesthesist_doctor_code'] == $post_data['anesthesist_doctor_code']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($anesthesist_doctor_code_data, [
                        'anesthesist_doctor_code' => $post_data['anesthesist_doctor_code'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('anesthesist_doctor_code_data', $anesthesist_doctor_code_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $anesthesist_doctor_code_data = $request->session()->get('anesthesist_doctor_code_data');
            $index = $post_data['remove_key'];
            unset($anesthesist_doctor_code_data[$index]);
            $request->session()->put('anesthesist_doctor_code_data', $anesthesist_doctor_code_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
    function get_ot_equipment_by_name(Request $request)
    {
        $data = $request->all();$output='';
        $results = DB::table('ot_equipments')->where(['status'=>1])->where('name','LIKE','%'.$data['equipment_name'].'%')->limit(20)->get();
        if($data['equipment_name'])
        {
            $output .= '
            <ul class="dropdownList" style="list-style-type: none; z-index: 2;background: white; position: absolute;">';
            if(count($results)>0)
            {
                foreach($results as $item)
                {
                    $dataUrl = url('ot/ot-equipment-id-session-data');
                    $output .= '
                        <li class="dropdown-item">
                            <a href="javascript:void(0)" id="equipment_id"  data-url="'.$dataUrl.'" data-send_type="add" 
                            data-id="'.$item->id.'" 
                            data-name="'.$item->name.'"
                        >'.$item->name.'</a>
                        </li>';
                }
            }
            else
            {
                $output .= '<li class="dropdown-item">No Data Found</li>';
            }
            echo $output .= '</ul>';
        }
    }
    function ot_equipment_id_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            // print_r($post_data); die();
            if (!$request->session()->has('equipment_id_data')) 
            {
                $equipment_id_data = array();
                array_push($equipment_id_data, [
                    'equipment_id' => $post_data['equipment_id'],
                ]);
                $request->session()->put('equipment_id_data', $equipment_id_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $equipment_id_data = $request->session()->get('equipment_id_data');
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($equipment_id_data); $index++) {
                    if ($equipment_id_data[$index]['equipment_id'] == $post_data['equipment_id']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($equipment_id_data, [
                        'equipment_id' => $post_data['equipment_id'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('equipment_id_data', $equipment_id_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $equipment_id_data = $request->session()->get('equipment_id_data');
            $index = $post_data['remove_key'];
            unset($equipment_id_data[$index]);
            $request->session()->put('equipment_id_data', $equipment_id_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
    function ot_asistant_surgeon_doctor_code_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            // print_r($post_data); die();
            if (!$request->session()->has('asistant_surgeon_doctor_code_data')) 
            {
                $asistant_surgeon_doctor_code_data = array();
                array_push($asistant_surgeon_doctor_code_data, [
                    'asistant_surgeon_doctor_code' => $post_data['asistant_surgeon_doctor_code'],
                ]);
                $request->session()->put('asistant_surgeon_doctor_code_data', $asistant_surgeon_doctor_code_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                
                $asistant_surgeon_doctor_code_data = $request->session()->get('asistant_surgeon_doctor_code_data');
                
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($asistant_surgeon_doctor_code_data); $index++) {
                    if ($asistant_surgeon_doctor_code_data[$index]['asistant_surgeon_doctor_code'] == $post_data['asistant_surgeon_doctor_code']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($asistant_surgeon_doctor_code_data, [
                        'asistant_surgeon_doctor_code' => $post_data['asistant_surgeon_doctor_code'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('asistant_surgeon_doctor_code_data', $asistant_surgeon_doctor_code_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $asistant_surgeon_doctor_code_data = $request->session()->get('asistant_surgeon_doctor_code_data');
            $index = $post_data['remove_key'];
            unset($asistant_surgeon_doctor_code_data[$index]);
            $request->session()->put('asistant_surgeon_doctor_code_data', $asistant_surgeon_doctor_code_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
    function ot_surub_nurse_user_id_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            // print_r($post_data); die();
            if (!$request->session()->has('surub_nurse_user_id_data')) 
            {
                $surub_nurse_user_id_data = array();
                array_push($surub_nurse_user_id_data, [
                    'surub_nurse_user_id' => $post_data['surub_nurse_user_id'],
                ]);
                $request->session()->put('surub_nurse_user_id_data', $surub_nurse_user_id_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $surub_nurse_user_id_data = $request->session()->get('surub_nurse_user_id_data');
                
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($surub_nurse_user_id_data); $index++) {
                    if ($surub_nurse_user_id_data[$index]['surub_nurse_user_id'] == $post_data['surub_nurse_user_id']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($surub_nurse_user_id_data, [
                        'surub_nurse_user_id' => $post_data['surub_nurse_user_id'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('surub_nurse_user_id_data', $surub_nurse_user_id_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $surub_nurse_user_id_data = $request->session()->get('surub_nurse_user_id_data');
            $index = $post_data['remove_key'];
            unset($surub_nurse_user_id_data[$index]);
            $request->session()->put('surub_nurse_user_id_data', $surub_nurse_user_id_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
    function ot_circulatory_user_id_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            // print_r($post_data); die();
            if (!$request->session()->has('circulatory_user_id_data')) 
            {
                $circulatory_user_id_data = array();
                array_push($circulatory_user_id_data, [
                    'circulatory_user_id' => $post_data['circulatory_user_id'],
                ]);
                $request->session()->put('circulatory_user_id_data', $circulatory_user_id_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $circulatory_user_id_data = $request->session()->get('circulatory_user_id_data');
                
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($circulatory_user_id_data); $index++) {
                    if ($circulatory_user_id_data[$index]['circulatory_user_id'] == $post_data['circulatory_user_id']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($circulatory_user_id_data, [
                        'circulatory_user_id' => $post_data['circulatory_user_id'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('circulatory_user_id_data', $circulatory_user_id_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $circulatory_user_id_data = $request->session()->get('circulatory_user_id_data');
            $index = $post_data['remove_key'];
            unset($circulatory_user_id_data[$index]);
            $request->session()->put('circulatory_user_id_data', $circulatory_user_id_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
    function ot_technical_user_id_session_data(Request $request)
    {
        $post_data = $request->all();
        $msg='';
        if($post_data['send_type']=='add')
        {
            // print_r($post_data); die();
            if (!$request->session()->has('technical_user_id_data')) 
            {
                $technical_user_id_data = array();
                array_push($technical_user_id_data, [
                    'technical_user_id' => $post_data['technical_user_id'],
                ]);
                $request->session()->put('technical_user_id_data', $technical_user_id_data);
                $msg = "Item Added Successfully";
            } 
            else 
            {
                $technical_user_id_data = $request->session()->get('technical_user_id_data');
                
                // #####  check data is exist or not
                $exists=0;
                for ($index = 0; $index < count($technical_user_id_data); $index++) {
                    if ($technical_user_id_data[$index]['technical_user_id'] == $post_data['technical_user_id']) {
                        $exists = 1;
                    }
                }
                if ($exists == 1) {
                    $msg = "Item Already Added";
                } else {
                    array_push($technical_user_id_data, [
                        'technical_user_id' => $post_data['technical_user_id'],
                    ]);
                    $msg = "Item Added Successfully";
                }
                $request->session()->put('technical_user_id_data', $technical_user_id_data);
            }
        }
        if($post_data['send_type']=='remove')
        {
            $technical_user_id_data = $request->session()->get('technical_user_id_data');
            $index = $post_data['remove_key'];
            unset($technical_user_id_data[$index]);
            $request->session()->put('technical_user_id_data', $technical_user_id_data);
            $msg = "item remove successfully";
        }
        return json_encode(['msg'=>$msg,'status'=>200]);
    }
}
