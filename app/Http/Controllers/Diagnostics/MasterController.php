<?php

namespace App\Http\Controllers\Diagnostics;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Diagnostics\DiagnosticMasterController;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pharmacy\Ph_intra_store;
use App\Models\Pharmacy\Ph_intra_store_user_wise;
use App\Models\Diagnostic\{
    Diagnostic_radiology_rights_master,
    Diagnostic_template_master,
    Diagnostic_radiology_reception,
    Diagnostic_reporting,
    Diagnostic_reporting_cart,
};

use DB;
use Session;

class MasterController extends DiagnosticMasterController
{
    function radiology_rights_master(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['users'] = User::where('status',1)->get();
        $results = Ph_intra_store::orderBy('id','DESC')->get();
        return view('diagnostics/radiology_rights_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_diagnostic_service_heads_by_user_id(Request $request)
    {   
        $post_data = $request->all();
        $results = DB::table('service_heads')->where('link_services',2)->get();
        $output = '';
            $i=1;
            foreach($results as $result){
                $resultRow = Diagnostic_radiology_rights_master::where(['user_id'=>$post_data['request_id'],'service_head_id'=>@$result->id])->first();
                if($resultRow)
                {
                    $checked = 'checked="checked"';
                }
                else
                {
                    $checked = '';
                }
                
            $output .= '
                <tr class="odd gradeX">
                    <td><input type="checkbox"  name="service_head_id[]" value="'.$result->id.'" '.@$checked.'></td>
                    <td>'.$i++.'</td>
                    <td>'.$result->name.'</td>
                </tr>';
            }
        echo $output;

    }
    function store_radiology_rights_master(Request $request)
    {
        if($post_data = $request->post())
        {
            // dd($post_data);
            ##########  check if user id already exist or not
            $resultRow = Diagnostic_radiology_rights_master::where(['user_id'=>$post_data['user_id']])->first();
            if($resultRow)
            {
                ##########  if user already exist then delete data
                Diagnostic_radiology_rights_master::where(['user_id'=>$post_data['user_id']])->delete();
            }
            ##########  insert data
            for($i=0; $i<count($post_data['service_head_id']); $i++)
            {
                $ins = new Diagnostic_radiology_rights_master;
                $ins->user_id = $post_data['user_id'];
                $ins->user_name = get_user_by_id($post_data['user_id'])->name;
                $ins->service_head_id = $post_data['service_head_id'][$i];
                $ins->service_head_name = get_service_head($post_data['service_head_id'][$i])->name;
                $ins->status = 1;
                $ins->save();
            }
            return redirect()->back()->with('success',"User radiology rights Update successfully.");
        }
    }
    function template_master(Request $request)
    {
        $page_data = get_current_page_data();
        $results['service_head'] = DB::table('service_heads')->where('link_services',2)->get();
        $results['template_master'] = Diagnostic_template_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('diagnostics/template_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function template_list(Request $request)
    {
        $page_data = get_current_page_data();
        $results['service_head'] = DB::table('service_heads')->where('link_services',2)->get();
        $results['template_master'] = Diagnostic_template_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
        return view('diagnostics/template_list',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_diagnostic_service_master_by_service_head_id(Request $request)
    {
        $post_data = $request->all();
        $results = DB::table('service_masters')->where('service_head_id', $post_data['request_id'])->get();
        $output = '<option value="">~~ Select One ~~</option>';
        foreach($results as $result)
        {
            $output .= '<option value="'.$result->sm_code.'">'.$result->service_name.'</option>';
        }
        echo $output;
    }
    function store_template_master(Request $request)
    {
        if($post_data = $request->post())
        {
            // $service_head_name = '';
            // for($service_head=0; $service_head < count($post_data['service_head_id']); $service_head++)
            // {
            //     $service_head_name .= get_service_head($post_data['service_head_id'][$service_head])->name.', ';
            // }
            // $service_master_name = '';
            // for($service_master=0; $service_master < count($post_data['service_master_id']); $service_master++)
            // {
            //     $service_master_name .= get_service_master_code($post_data['service_master_id'][$service_master])->service_name.', ';
            // }
            // $service_head_id = implode(', ', $post_data['service_head_id']);
            // $service_master_id = implode(', ', $post_data['service_master_id']);
                
            $ins = new Diagnostic_template_master;
            $ins->service_head_id = $post_data['service_head_id'];
            $ins->service_head_name = get_service_head($post_data['service_head_id'])->name;
            $ins->service_master_id = $post_data['service_master_id'];
            $ins->service_master_name = get_service_master_code($post_data['service_master_id'])->service_name;
            $ins->template_title = strtoupper($post_data['template_title']);
            $ins->template_details = $post_data['template_details'];
            $ins->status = 1;
            $ins->created_by_id = Auth()->User()->id;
            $ins->created_by_name = Auth()->User()->name;
            $ins->center_code = Auth()->User()->center_code;
            $ins->timestamp = time();
            $ins->save();
            return redirect()->back()->with('success',"Template Store successfully.");
        }
    }
    function edit_template_master(Request $request, $id, $timestamp)
    {
        $page_data = get_current_page_data();
        $results['service_head'] = DB::table('service_heads')->where('link_services',2)->get();
        $page_data['template'] = Diagnostic_template_master::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        if($postData = $request->all())
        {
            // $service_head_name = '';
            // for($service_head=0; $service_head < count($postData['service_head_id']); $service_head++)
            // {
            //     $service_head_name .= get_service_head($postData['service_head_id'][$service_head])->name.', ';
            // }
            // $service_master_name = '';
            // for($service_master=0; $service_master < count($postData['service_master_id']); $service_master++)
            // {
            //     $service_master_name .= get_service_master_code($postData['service_master_id'][$service_master])->service_name.', ';
            // }
            // $service_head_id = implode(', ', $postData['service_head_id']);
            // $service_master_id = implode(', ', $postData['service_master_id']);
           

            $up['service_head_id'] = $postData['service_head_id'];
            $up['service_head_name'] = get_service_head($postData['service_head_id'])->name;
            $up['service_master_id'] = $postData['service_master_id'];
            $up['service_master_name'] = get_service_master_code($postData['service_master_id'])->service_name;
            $up['template_title'] = strtoupper($postData['template_title']);
            $up['template_details'] = $postData['template_details'];
            Diagnostic_template_master::where(['id'=>$id,'timestamp'=>$timestamp])->update($up);
            return redirect('diagnostics/master/template-master')->with('success',"Template Update successfully.");
        }
        else
        {
            return view('diagnostics/template_master',['results'=>$results,'page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestamp]);
        }
    }
    function delete_template_master(Request $request, $id, $timestamp)
    {
        Diagnostic_template_master::where(['id'=>$id,'timestamp'=>$timestamp])->update(['status'=>2]);
        return redirect()->back()->with('error',"Template remove successfully.");
    }
    function get_diagnostic_radiology_receptions(Request $request)
    {
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['get_current_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['get_current_date']));
            $search_qry = Diagnostic_radiology_reception::query();
            if($post_data['get_service_type']!='')
            {
                if($post_data['get_service_type']=='all')
                {
                    $search_qry->whereIn('service_type',['OPD','IPD']);
                }
                else
                {
                    $search_qry->where(['service_type'=>$post_data['get_service_type']]);
                }  
            }
            if($post_data['get_service_status']!='')
            {
                if($post_data['get_service_status']=='all')
                {
                    $search_qry->whereIn('status',['0','1']);
                }
                else
                {
                    $search_qry->where(['status'=>$post_data['get_service_status']]);
                }  
            }
            $results = $search_qry->where(['patient_type'=>Auth()->User()->user_type])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            $output = '';
            $csrf_token = csrf_token();
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    if($result->status==1){$status = 'Done';}else{$status = 'Pending';}
                    $output .= '
                    <tr>
                        <td>'.$result->request_id.'</td>
                        <td>
                            <form method="post" action="reporting" autocomplete="off">
                                <input type="hidden" name="_token" value="'.$csrf_token.'">
                                <input type="hidden" name="reception_id" value="'.$result->reception_id.'">
                                <input type="hidden" name="request_no" value="'.$result->request_id.'">
                                <input type="hidden" name="ipid_opid" value="'.$result->ipid_opid.'">
                                <input type="hidden" name="uhid" value="'.$result->uhid.'">
                                <input type="submit" class="btn btn-info m-r-20" value="'.$result->ipid_opid.'">
                            </form>
                        </td>
                        <td>'.$result->uhid.'</td>
                        <td>'.$result->patient_name.'</td>
                        <td>'.$result->service_type.'</td>
                        <td>'. $status.'</td>
                    </tr>
                    ';
                }
            }
            else
            {
                $output .= '<tr><td colspan="5" align="center">No Data Available!!!</td></tr> ';
            }
            echo $output;
        }
    }
    function store_template_in_session(Request $request)
    {
        $data = $request->all();
        ##########  check diagnostic type
        if($data['diagnostic_type']=='reporting')
        {
            ##########  check session exist or not if session exist then remove all session data
            if($request->session()->get('service_order_id') && $request->session()->get('template_id'))
            {
                ########### session exist remove all session data add new session data
                $request->session()->forget('service_order_id');
                $request->session()->forget('template_id');
                $request->session()->forget('template_title');
                $request->session()->forget('template_details');
                $request->session()->put('service_order_id',$data['service_order_id']);
                $request->session()->put('template_id', $data['template_id']);
                $request->session()->put('template_title',$data['template_title']);
                $request->session()->put('template_details', $data['template_details']);
            }
            else
            {
                ##########  session not exist store session data
                $request->session()->put('service_order_id',$data['service_order_id']);
                $request->session()->put('template_id', $data['template_id']);
                $request->session()->put('template_title',$data['template_title']);
                $request->session()->put('template_details', $data['template_details']);
            }
        }
        if($data['diagnostic_type']=='authorization')
        {
            ##########  check session exist or not if session exist then remove all session data
            if($request->session()->get('order_id') && $request->session()->get('template_details'))
            {
                ########### session exist remove all session data add new session data
                $request->session()->forget('order_id');
                $request->session()->forget('template_details');
                $request->session()->put('order_id',$data['order_id']);
                $request->session()->put('template_details', $data['template_details']);
            }
            else
            {
                ##########  session not exist store session data
                $request->session()->put('order_id',$data['order_id']);
                $request->session()->put('template_details', $data['template_details']);
            }
            return redirect()->back()->with('success',"Template Update Successfully.");
        }
        echo "Data Save successfully";
    }
    function get_diagnostic_reporting(Request $request)
    {
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['get_current_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['get_current_date']));
            $search_qry = Diagnostic_reporting::query();
            if($post_data['get_service_type']!='')
            {
                if($post_data['get_service_type']=='all')
                {
                    $search_qry->whereIn('service_type',['OPD','IPD']);
                }
                else
                {
                    $search_qry->where(['service_type'=>$post_data['get_service_type']]);
                }  
            }
            if($post_data['get_service_status']!='')
            {
                if($post_data['get_service_status']=='all')
                {
                    $search_qry->whereIn('status',['0','1']);
                }
                else
                {
                    $search_qry->where(['status'=>$post_data['get_service_status']]);
                }  
            }
            $results = $search_qry->whereBetween('created_at',[$from_date,$to_date])->where(['patient_type'=>Auth()->User()->user_type])->orderBy('id','DESC')->get();
            $output = '';
            $csrf_token = csrf_token();
            if(count($results)>0)
            {
                foreach($results as $result)
                {
                    if($result->status==1){$status = 'Done';}else{$status = 'Pending';}
                    $output .= '
                    <tr>
                        <td>'.$result->request_id.'</td>
                        <td>
                            <form method="get" action="reporting-authorized" autocomplete="off">
                                <input type="hidden" name="_token" value="'.$csrf_token.'">
                                <input type="hidden" name="reporting_id" value="'.$result->reporting_id.'">
                                <input type="hidden" name="request_no" value="'.$result->request_id.'">
                                <input type="hidden" name="ipid_opid" value="'.$result->ipid_opid.'">
                                <input type="hidden" name="uhid" value="'.$result->uhid.'">
                                <input type="submit" class="btn btn-info m-r-20" value="'.$result->ipid_opid.'">
                            </form>
                        </td>
                        <td>'.$result->uhid.'</td>
                        <td>'.$result->patient_name.'</td>
                        <td>'.$result->service_type.'</td>
                        <td>'. $status.'</td>
                    </tr>
                    ';
                }
            }
            else
            {
                $output .= '<tr><td colspan="5" align="center">No Data Available!!!</td></tr> ';
            }
            echo $output;
        }
    }
}
