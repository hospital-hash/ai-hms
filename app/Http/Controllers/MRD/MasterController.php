<?php

namespace App\Http\Controllers\MRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IPD\IpdFinalDiagnostic;
use App\Models\IPD\IpdDiagnosticType;

class MasterController extends Controller
{
    function storeDiagnosisType(Request $request)
    {
        $post_data = $request->post();
        //////////  form validation //////////
        $request->validate([
            'name'  => 'required',
        ]);
        $status = 1;
        //////////  insert data //////////
        $db = new IpdDiagnosticType;
        $db->code = 'IDT'.time();
        $db->name = strtoupper($post_data['name']);
        $db->status = $status;
        $db->center_code = Auth()->User()->center_code;
        $db->created_by_id = Auth()->User()->id;
        $db->created_by_name = Auth()->User()->name;
        $db->save();
        return redirect()->back()->with('success','Data Added Successfully.');
    }
    ##########  start ward master
    function finalDiagnostic(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['diagnoType'] = IpdDiagnosticType::where('status',1)->orderBy('name','asc')->get();
        $results = IpdFinalDiagnostic::whereIn('status',[0,1])->orderBy('name','asc')->paginate(2000);
        return view('mrd/finalDiagnostic',['results'=>$results,'page_data'=>$page_data]);
    
    }
    function storeFinalDiagnostic(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
            ]);
            $status = @$post_data['status'] ? 1 : 0;
            //////////  insert data //////////
            $db = new IpdFinalDiagnostic;
            $db->code = $post_data['code'];
            $db->name = strtoupper($post_data['name']);
            $db->status = $status;
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->ipd_diagnostic_type_id = $post_data['diagno_type_id'];
            $db->ipd_diagnostic_type_name = get_ipd_diagnostic_types_row_by_id($post_data['diagno_type_id'])->name;
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function finalDiagnosticStatus(Request $request,$id)
    {
        $row = Ward_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Ward_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Floor Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Ward_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Floor Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function UpdatefinalDiagnostic(Request $request,$id)
    {
        $page_data = get_current_page_data();
        $results = IpdFinalDiagnostic::whereIn('status',[0,1])->orderBy('name','asc')->paginate(2000);
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            $status = @$post_data['status'] ? 1 : 0;
            //////////  update data //////////
            $db['name'] = strtoupper($post_data['name']);
            $db['status'] = $status;
            IpdFinalDiagnostic::where('id',$id)->update($db);
            return redirect('mrd/master/flnal-diagnostic')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $row = IpdFinalDiagnostic::where('id',$id)->first();
            return view('mrd/finalDiagnostic',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function deleteFinalDiagnostic(Request $request,$id)
    {
        IpdFinalDiagnostic::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Data Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
}
