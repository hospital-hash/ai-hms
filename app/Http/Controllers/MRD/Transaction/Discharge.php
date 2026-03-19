<?php

namespace App\Http\Controllers\MRD\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use QRCode;

use App\Models\IPD\IPD_Consultation;
use App\Models\OPD\OPD_Consultation;
use Illuminate\Support\Str;
use App\Models\MRD\{
    Mrd_chief_complain,
    Mrd_advance_on_discharge,
    Mrd_discharge_summary,
    Mrd_discharge_summary_baby,
    Mrd_discharge_summary_drug_advice,
    Mrd_discharge_type,
    Mrd_drug_advice,
    Mrd_family_history,
    Mrd_local_examination,
    Mrd_medical_history,
    Mrd_present_complaint,
    Mrd_surgical_history,
    Mrd_treatment_given,
};
error_reporting(0);
class Discharge extends Controller
{
    private $uuid;
    public function __construct()
    {
        $this->uuid = Str::uuid()->toString();   
    }
    function discharge_process(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/discharge_process',['results'=>$results,'page_data'=>$page_data]);
    }
    function discharge_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/discharge_summary',['results'=>$results,'page_data'=>$page_data]);
    }
    function opd_patient_by_department_id(Request $request)
    {
        $ipd_conslts = OPD_Consultation::where(['department_id'=>$request->get('request_id')])->get();
        $output = '';
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4">
            <thead>
                <tr class="theade_tr_style">
                    <th> IPID	 </th>
                    <th> Patient Name </th>
                    <th> Age </th>
                    <th> Gender	 </th>
                    
                </tr>
            </thead>
            <tbody>';
            if(count($ipd_conslts)>0)
            {
            foreach($ipd_conslts as $ipd_conslt){
            $output .= '
            <form method="post" action="/get_patient_detail_for_mrd">
            <input type="hidden" name="_token" value="'.csrf_token().'" />
            <input type="hidden" name="id" value="'.$ipd_conslt->member_code.'">
            <input type="hidden" name="patient_type" value="opd">
                <tr class="odd gradeX">
                    <td><a href="'.$ipd_conslt->id.'/get_patient_detail_for_mrd/opd" class="btn btn-info m-r-20">'.$ipd_conslt->op_id.'</a></td>
                    <td>'.$ipd_conslt->first_name.' '.$ipd_conslt->middle_name.' '.$ipd_conslt->last_name.'</td>
                    <td>'.$ipd_conslt->age.'</td>
                    <td>'.get_gender_by_id($ipd_conslt->gender)->name.'</td>
                </tr>
            </form>    
            ';
            } }
            else
            {
            $output .= '<tr><td colspan="4" align="center">No Data Found</td></tr>'; 
            }
            $output .= '
                </tbody>
            </table>
        
        ';
        echo $output;
    }
    function ipd_patient_by_sub_ward_id(Request $request)
    {
        $post_data = $request->all();
        $ipd_conslts = IPD_Consultation::where(['sub_ward_id'=>$request->get('request_id'),'status'=>1])->get();
        $output = '';
        $output .= '
            <table class="table table-striped table-hover full-width"
            id="example4">
            <thead>
                <tr class="theade_tr_style">
                    <th> IPID	 </th>
                    <th> Patient Name </th>
                    <th> Age </th>
                    <th> Gender	 </th>
                    
                </tr>
            </thead>
            <tbody>';
            if(count($ipd_conslts)>0)
            {
            foreach($ipd_conslts as $ipd_conslt){
            $output .= '
            <form method="post" action="/get_patient_detail_for_mrd">
            <input type="hidden" name="_token" value="'.csrf_token().'" />
            <input type="hidden" name="id" value="'.$ipd_conslt->ip_id.'">
            <input type="hidden" name="patient_type" value="ipd">
                <tr class="odd gradeX">
                    <td><a href="'.$ipd_conslt->id.'/get_patient_detail_for_mrd/ipd" class="btn btn-info m-r-20">'.$ipd_conslt->ip_id.'</a></td>
                    <td>'.$ipd_conslt->first_name.' '.$ipd_conslt->middle_name.' '.$ipd_conslt->last_name.'</td>
                    <td>'.$ipd_conslt->age.'</td>
                    <td>'.get_gender_by_id($ipd_conslt->gender)->name.'</td>
                </tr>
            </form>    
            ';
            } }
            else
            {
            $output .= '<tr><td colspan="4" align="center">No Data Found</td></tr>'; 
            }
            $output .= '
                </tbody>
            </table>
        
        ';
        echo $output;
    }
    function get_patient_detail_for_mrd(Request $request, $id, $type)
    {
        if($type=='ipd')
        {
            $qry = IPD_Consultation::where(['id'=>$id])->first();
            $patient_id = $qry->ip_id;
            $patient_uhid = $qry->member_code;
        }
        if($type=='opd')
        {
            $qry = OPD_Consultation::where(['id'=>$id])->first();
            $patient_id = $qry->op_id;
            $patient_uhid = $qry->member_code;
        }
        if($qry)
        {
            if($request->session()->get('mrd_patient_type') && $request->session()->get('mrd_patient_id') && $request->session()->get('patient_uhid'))
            {
                $request->session()->forget('mrd_patient_type');
                $request->session()->forget('mrd_patient_id');
                $request->session()->forget('patient_uhid');
            }
            
            $request->session()->put('mrd_patient_type',$type);
            $request->session()->put('mrd_patient_id',$patient_id);
            $request->session()->put('patient_uhid',$patient_uhid);
            return redirect()->back()->with('success',$patient_id.' Activated Now.');
        }
        else
        {
            return redirect()->back()->with('error','Invalid Member.');
        }
    }
    function store_chief_complain(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db = new Mrd_chief_complain;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_present_complain(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db = new Mrd_present_complaint;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_medical_history(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db = new Mrd_medical_history;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_surgical_history(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  store data //////////
            $db = new Mrd_surgical_history;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_family_history(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  store data //////////
            $db = new Mrd_family_history;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_local_examination(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  store data //////////
            $db = new Mrd_local_examination;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_treatment_given(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  store data //////////
            $db = new Mrd_treatment_given;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function store_advice_discharge(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  store data //////////
            $db = new Mrd_advance_on_discharge;
            $db->name = $post_data['name'];
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->status = 1;
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function baby_discharge_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/baby_discharge_summary',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_baby_info(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['discharge_summary_id']!='')
            {
                $mrd_discharge_summary_id = $post_data['discharge_summary_id'];
                $status = 1;
            }
            else
            {
                $mrd_discharge_summary_id = '';
                $status = 0;
            }
            if($request->session()->get('baby_info_session_id'))
            {
                $baby_info_session_id = $request->session()->get('baby_info_session_id');
            }
            else
            {
                $request->session()->put('baby_info_session_id', mt_rand(00000000,99999999));
                $baby_info_session_id = $request->session()->get('baby_info_session_id');
            }
            $db = new Mrd_discharge_summary_baby;
            $db->session_id = $baby_info_session_id;
            $db->mrd_discharge_summary_id = $mrd_discharge_summary_id;
            $db->date = $post_data['date'];
            $db->time = $post_data['time'];
            $db->gender_id = $post_data['gender_id'];
            $db->gender_name = get_gender_by_id($post_data['gender_id'])->name;
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->timestamp = time();
            $db->status = $status;
            $db->save();
            if($db)
            {
                echo "data save successfully.";
            }
            else
            {
                echo "data not saved yet.";
            }
        }
        
    }
    function remove_baby_info(Request $request)
    {
        Mrd_discharge_summary_baby::where(['id'=>$request->get('request_id')])->delete();
        echo 'item remove successfully';
    }
    function store_drug_advice(Request $request)
    {
        if($post_data = $request->all())
        {
            if($post_data['discharge_summary_id']!='')
            {
                $mrd_discharge_summary_id = $post_data['discharge_summary_id'];
                $status = 1;
            }
            else
            {
                $mrd_discharge_summary_id = '';
                $status = 0;
            }
            if($request->session()->get('drug_adv_session_id'))
            {
                $drug_adv_session_id = $request->session()->get('drug_adv_session_id');
            }
            else
            {
                $request->session()->put('drug_adv_session_id', mt_rand(00000000,99999999));
                $drug_adv_session_id = $request->session()->get('drug_adv_session_id');
            }
            $db = new Mrd_discharge_summary_drug_advice;
            $db->session_id = $drug_adv_session_id;
            $db->mrd_discharge_summary_id = $mrd_discharge_summary_id;
            $db->item_id = $post_data['item_id'];
            $db->item_name = get_ph_item_master($post_data['item_id'])->name;
            $db->drug_adv_id = $post_data['drug_advice_id'];
            $db->drug_adv_name = get_mrd_drug_advances_by_id($post_data['drug_advice_id'])->name;
            $db->duragion_session = $post_data['duration_session'];
            $db->duragion_time = $post_data['duration_time'];
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->timestamp = time();
            $db->status = $status;
            $db->save();
            if($db)
            {
                echo "data save successfully.";
            }
            else
            {
                echo "data not saved yet.";
            }
        }
        
    }
    function remove_drug_advice(Request $request)
    {
        Mrd_discharge_summary_drug_advice::where(['id'=>$request->get('request_id')])->delete();
        echo 'item remove successfully';
    }
    function save_discharge_summary(Request $request)
    {
        if($post_data = $request->post())
        {
            ##########  convert array to string 
            $chief_complain_id = (@$post_data['chief_complain_id']!='') ? implode(', ', @$post_data['chief_complain_id']) : '';
            $present_complain_id = (@$post_data['present_complain_id']!='') ? implode(', ', @$post_data['present_complain_id']) : '';
            $medical_history_id = (@$post_data['medical_history_id']!='') ? implode(', ', @$post_data['medical_history_id']) : '';
            $surgical_history_id = (@$post_data['surgical_history']!='') ? implode(', ', @$post_data['surgical_history']) : '';
            $family_history_id = (@$post_data['family_history_id']!='') ? implode(', ', @$post_data['family_history_id']) : '';
            $local_examination_id = (@$post_data['local_examination_id']!='') ? implode(', ', @$post_data['local_examination_id']) : '';
            $treatment_given_id = (@$post_data['treatment_given_id']!='') ? implode(', ', @$post_data['treatment_given_id']) : '';
            $advance_on_discharge_id = (@$post_data['advance_on_discharge_id']!='') ? implode(', ', @$post_data['advance_on_discharge_id']) : '';
            ##########  if discharge summary final submited
            $final_submited = Mrd_discharge_summary::where(['uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['ipid_opid'],'status'=>1])->first();
            if($final_submited)
            {
                return redirect()->back()->with('error','Discharge summary already final submited.');

            }
            ##########  after convert array to string check patient data exist or not
            $check_summary_status = Mrd_discharge_summary::where(['uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['ipid_opid'],'status'=>0])->first();
            if($check_summary_status)
            {
                ##########  if data exist then update data
                $db['type'] = @$post_data['service_type'];
                $db['date_of_discharge'] = @$post_data['date_of_discharge'];
                $db['final_diagnosis'] = @$post_data['final_diagnosis'];
                $db['chief_complain_id'] = @$chief_complain_id;
                $db['chief_complain_text'] = @$post_data['chief_complain_text'];
                $db['present_complaints_id'] = @$present_complain_id;
                $db['present_complaints_text'] = @$post_data['present_complain_text'];
                $db['medical_history_id'] = @$medical_history_id;
                $db['medical_history_text'] = @$post_data['medical_history_text'];
                $db['surgical_history_id'] = @$surgical_history_id;
                $db['surgical_history_text'] = @$post_data['surgical_history_text'];
                $db['lmp'] = @$post_data['lmp'];
                $db['edd'] = @$post_data['edd'];
                $db['gravida_para'] = @$post_data['para'];
                $db['family_history_id'] = @$family_history_id;
                $db['family_history_text'] = @$post_data['family_history_text'];
                $db['development_history'] = @$post_data['development_history'];
                $db['vaccination_details'] = @$post_data['vaccination_details'];
                $db['known_allergies'] = @$post_data['known_aliergies'];
                $db['all_other_signficant_location'] = @$post_data['significant_info'];
                $db['local_examination_id'] = @$local_examination_id;
                $db['local_examination_text'] = @$post_data['local_examination_text'];
                $db['operative_note_text'] = @$post_data['operative_note'];
                $db['course_during_hopsital_days'] = @$post_data['course_during_hopsital_days'];
                $db['treatment_given_id'] = @$treatment_given_id;
                $db['treatment_given_text'] = @$post_data['treatment_given_text'];
                $db['investigation'] = @$post_data['investigation_text'];
                $db['operative_details'] = @$post_data['operative_details'];
                $db['radiology_note'] = @$post_data['radiology_notes'];
                $db['nature_of_discharge'] = @$post_data['discharge_type_id'];
                $db['advaice_on_discharge_id'] = @$advance_on_discharge_id;
                $db['advaice_on_discharge_text'] = @$post_data['advance_on_discharge_text'];
                $db['diet_advice'] = @$post_data['diet_advance'];
                $db['other_information'] = @$post_data['other_information'];
                $db['follow_up'] = @$post_data['follow_up'];
                $db['follow_up_date'] = @$post_data['follow_up_date'];
                Mrd_discharge_summary::where(['uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['ipid_opid'],'status'=>0])->update($db);
                $request->session()->forget('drug_adv_session_id');
                $request->session()->forget('baby_info_session_id');
                return redirect()->back()->with('success','Data Update Successfully.');
            }
            else
            {
                $uuid = $this->uuid;
                // genrate qr code for ipd consultation
                $qr_code_name = url("patient-discharge-summary/".$uuid);
                $qrcode=time().'.png';
                $path= website_setting()->assets.'/qr_code/mrd/discharge_summary/'.$qrcode;
                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                //  insert data into discharg summary
                $db = new Mrd_discharge_summary;
                $db->code = $uuid;
                $db->qr_code = $qrcode;
                $db->uhid = $post_data['uhid'];
                $db->opid_ipid = @$post_data['ipid_opid'];
                $db->type = @$post_data['service_type'];
                $db->date_of_discharge = @$post_data['date_of_discharge'];
                $db->final_diagnosis = @$post_data['final_diagnosis'];
                $db->chief_complain_id = @$chief_complain_id;
                $db->chief_complain_text = @$post_data['chief_complain_text'];
                $db->present_complaints_id = @$present_complain_id;
                $db->present_complaints_text = @$post_data['present_complain_text'];
                $db->medical_history_id = @$medical_history_id;
                $db->medical_history_text = @$post_data['medical_history_text'];
                $db->surgical_history_id = @$surgical_history_id;
                $db->surgical_history_text = @$post_data['surgical_history_text'];
                $db->lmp = @$post_data['lmp'];
                $db->edd = @$post_data['edd'];
                $db->gravida_para = @$post_data['para'];
                $db->family_history_id = @$family_history_id;
                $db->family_history_text = @$post_data['family_history_text'];
                $db->development_history = @$post_data['development_history'];
                $db->vaccination_details = @$post_data['vaccination_details'];
                $db->known_allergies = @$post_data['known_aliergies'];
                $db->all_other_signficant_location = @$post_data['significant_info'];
                $db->local_examination_id = @$local_examination_id;
                $db->local_examination_text = @$post_data['local_examination_text'];
                $db->operative_note_text = @$post_data['operative_note'];
                $db->course_during_hopsital_days = @$post_data['course_during_hopsital_days'];
                $db->treatment_given_id = @$treatment_given_id;
                $db->treatment_given_text = @$post_data['treatment_given_text'];
                $db->investigation = @$post_data['investigation_text'];
                $db->operative_details = @$post_data['operative_details'];
                $db->radiology_note = @$post_data['radiology_notes'];
                $db->nature_of_discharge = @$post_data['discharge_type_id'];
                $db->advaice_on_discharge_id = @$advance_on_discharge_id;
                $db->advaice_on_discharge_text = @$post_data['advance_on_discharge_text'];
                $db->diet_advice = @$post_data['diet_advance'];
                $db->other_information = @$post_data['other_information'];
                $db->follow_up = @$post_data['follow_up'];
                $db->follow_up_date = @$post_data['follow_up_date'];
                $db->center_code = Auth()->User()->center_code;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->timestamp = time();
                $db->short_url = Str::random(10).mt_rand(000,999);
                $db->save();
                $drug_adv_session_id = $request->session()->get('drug_adv_session_id');
                $baby_info_session_id = $request->session()->get('baby_info_session_id');
                Mrd_discharge_summary_baby::where(['session_id'=>$baby_info_session_id])->update(['mrd_discharge_summary_id'=>$db->id,'status'=>1]);
                Mrd_discharge_summary_drug_advice::where(['session_id'=>$drug_adv_session_id])->update(['mrd_discharge_summary_id'=>$db->id,'status'=>1]);
                $request->session()->forget('drug_adv_session_id');
                $request->session()->forget('baby_info_session_id');
                return redirect()->back()->with('success','Data Saved Successfully.');
            }
        }        
    }
    function final_submit($id,$timestamp)
    {
        $result = Mrd_discharge_summary::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        if($result)
        {
            Mrd_discharge_summary::where(['id'=>$id,'timestamp'=>$timestamp])->update(['status'=>1]);
            return redirect()->back()->with('success','Discharge summary final submited Successfully.');
        }
    }
    function discharge_summary_print($id,$timestamp)
    {
        $result = Mrd_discharge_summary::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        $drug_davs = Mrd_discharge_summary_drug_advice::where(['mrd_discharge_summary_id'=>$id])->get();
        return view('mrd/discharge_summary_print',['result'=>$result,'drug_davs'=>$drug_davs]);
    }
    function patient_summary($uhid_shortUrl)
    {
        $result = Mrd_discharge_summary::Orwhere(['short_url'=>$uhid_shortUrl,'code'=>$uhid_shortUrl])->first();
        if($result==true)
        {
            $drug_davs = Mrd_discharge_summary_drug_advice::where(['mrd_discharge_summary_id'=>$id])->get();
            return view('mrd/discharge_summary_print',['result'=>$result,'drug_davs'=>$drug_davs]);
        }
        else
        {
            return redirect()->back()->with('error','invalid url.');
        }
    }
}
