<?php

namespace App\Http\Controllers\MRD\Transaction;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\IPD\IPD_Consultation;
use App\Models\OPD\OPD_Consultation;

class Discharge extends Controller
{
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
        $ipd_conslts = IPD_Consultation::where(['sub_ward_id'=>$request->get('request_id')])->get();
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
        }
        if($type=='opd')
        {
            $qry = OPD_Consultation::where(['id'=>$id])->first();
            $patient_id = $qry->op_id;
        }
        if($qry)
        {
            if($request->session()->get('mrd_patient_type') && $request->session()->get('mrd_patient_id'))
            {
                $request->session()->forget('mrd_patient_type');
                $request->session()->forget('mrd_patient_id');
            }
            
            $request->session()->put('mrd_patient_type',$type);
            $request->session()->put('mrd_patient_id',$patient_id);
            return redirect()->back()->with('success',$patient_id.' Activated Now.');
        }
        else
        {
            return redirect()->back()->with('error','Invalid Member.');
        }
    }
    function baby_discharge_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        return view('mrd/baby_discharge_summary',['results'=>$results,'page_data'=>$page_data]);
    }
}
