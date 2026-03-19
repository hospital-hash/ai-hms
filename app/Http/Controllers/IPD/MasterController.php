<?php

namespace App\Http\Controllers\IPD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

use App\Models\IPD\Floor_master;
use App\Models\IPD\Ward_master;
use App\Models\IPD\Sub_ward;
use App\Models\IPD\IpdFinalDiagnostic;
use App\Models\IPD\Bed_Master;
use App\Models\HR_Payroll\Hospital_department;
use App\Models\HR_Payroll\Hospital_sub_department;
error_reporting(0);
class MasterController extends Controller
{
    ##########  start floor master
    function floor_master(Request $request)
    {
        $page_data = array("page_title" => "Floor Master", "page_url" => "ipd/floor-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                
            ]);
            //////////  insert data //////////
            $db = new Floor_master;
            $db->name = $post_data['name'];
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Floor_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
            return view('ipd/floor_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function floor_master_status(Request $request,$id)
    {
        $row = Floor_master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            Floor_master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Floor Master Inactive Successfully.";
        }
        if($row->status==0)
        {
            Floor_master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Floor Master Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function update_floor_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Floor Master", "page_url" => "ipd/floor-master","update_url"=>"ipd/floor-master/update/".$id);
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            Floor_master::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Floor_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
            $row = Floor_master::where('id',$id)->first();
            return view('ipd/floor_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_floor_master(Request $request,$id)
    {
        Floor_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Floor Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end floor master
    ##########  start ward master
    function ward_master(Request $request)
    {
        $page_data = array("page_title" => "Ward Master", "page_url" => "ipd/floor-master");
        if($post_data = $request->all())
        {
            // dd($post_data);
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                
            ]);
            $status = @$post_data['status'] ? 1 : 0;
            //////////  insert data //////////
            $db = new Ward_master;
            $db->name = strtoupper($post_data['name']);
            $db->department_id = $post_data['department_id'];
            $db->service_role_id = $post_data['service_role_id'];
            $db->priority = $post_data['priority'];
            $db->status = $status;
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Ward_master::whereIn('status',[0,1])->orderBy('name','asc')->get();
            return view('ipd/ward_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ward_master_status(Request $request,$id)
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
    function update_ward_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Ward Master", "page_url" => "ipd/ward-master","update_url"=>"ipd/ward-master/update/".$id);
        $page_data['department'] = Hospital_sub_department::orderBy('name','asc')->get();
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            $status = @$post_data['status'] ? 1 : 0;
            //////////  update data //////////
            $db['name'] = strtoupper($post_data['name']);
            // $db['department_id'] = $post_data['department_id'];
            $db['service_role_id'] = $post_data['service_role_id'];
            $db['priority'] = $post_data['priority'];
            $db['status'] = $status;
            Ward_master::where('id',$id)->update($db);
            Sub_ward::where(['ward_master_id'=>$id])->update(['status'=>$status]);
            return redirect('ipd/ward-master')->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Ward_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
            $row = Ward_master::where('id',$id)->first();
            return view('ipd/ward_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_ward_master(Request $request,$id)
    {
        Ward_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Ward Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end ward master
    ##########  start dependent ward
    function dependent_ward(Request $request,$ward_id)
    {
        $page_data = array("page_title" => "Dependent Ward", "page_url" => "ipd/dependent-ward/$ward_id");
        $page_data['department'] = Hospital_sub_department::orderBy('name','asc')->get();
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                
            ]);
            $status = @$post_data['status'] ? 1 : 0;
            //////////  insert data //////////
            $db = new Sub_ward;
            $db->ward_master_id = $ward_id;
            $db->department_id = $post_data['department_id'];
            $db->name = strtoupper($post_data['name']);
            $db->status = $status;
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Sub_ward::whereIn('status',[0,1])->where('ward_master_id',$ward_id)->orderBy('id','DESC')->get();
            return view('ipd/dependent_ward',['results'=>$results,'page_data'=>$page_data,'ward_id'=>$ward_id]);
        }
    }
    function dependent_ward_status(Request $request,$ward_id,$id)
    {
        $row = Sub_ward::where(['ward_master_id'=>$ward_id,'id'=>$id])->first();
        if($row->status==1)
        {
            Sub_ward::where(['ward_master_id'=>$ward_id,'id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "Dependent Ward Inactive Successfully.";
        }
        if($row->status==0)
        {
            Sub_ward::where(['ward_master_id'=>$ward_id,'id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "Dependent ward Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function update_dependent_ward(Request $request, $ward_id, $id)
    {
        $page_data = array("page_title" => "Dependent Ward", "page_url" => "ipd/dependent-ward/$ward_id","update_url"=>"ipd/dependent-ward/update/$ward_id/".$id);
        $page_data['department'] = Hospital_sub_department::orderBy('name','asc')->get();
        if($post_data = $request->all())
        {
            $request->validate([
                'name'  => 'required',
            ]);
            //////////  update data //////////
            $status = @$post_data['status'] ? 1 : 0;
            $bed_status = ($post_data['status']) ? 1 : 2;
            $db['department_id'] = $post_data['department_id'];
            $db['name'] = strtoupper($post_data['name']);
            $db['status'] = $status;
            Sub_ward::where(['ward_master_id'=>$ward_id,'id'=>$id])->update($db);
            // $beds = DB::table('bed_masters')->where(['sub_ward_id'=>$id])->update(['status'=>$bed_status]);
            return redirect('ipd/dependent-ward/'.$ward_id)->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = Sub_ward::whereIn('status',[0,1,2])->where(['ward_master_id'=>$ward_id])->orderBy('id','DESC')->get();
            $row = Sub_ward::where(['ward_master_id'=>$ward_id,'id'=>$id])->first();
            return view('ipd/dependent_ward',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_dependent_ward(Request $request, $ward_id,$id)
    {
        Sub_ward::where(['ward_master_id'=>$ward_id,'id'=>$id])->update(['status'=>3]);
        $response = "success";
        $message = "Dependent Ward Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ##########  end dependent ward
    ##########  start bed Master
    function bed_master(Request $request)
    {
        $page_data = array("page_title" => "Bed Master", "page_url" => "ipd/bed-master");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'floor_id'  => 'required',
                'sub_ward_id'  => 'required',
                'bed_number'  => 'required',
                'unit_id'  => 'required',
            ]);
            //////////  insert data //////////
            $status = @$post_data['status'] ? 1 : 2;
            $db = new Bed_master;
            $db->floor_master_id = $post_data['floor_id'];
            $db->sub_ward_id = $post_data['sub_ward_id'];
            $db->bed_number = $post_data['bed_number'];
            $db->unit_id = $post_data['unit_id'];
            $db->external = @$post_data['external'];
            $db->status = $status;
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Bed_master::with([
                'floor:id,name',
                'subWard:id,name', 
                'unit:id,unit_name',
                'activeAdmission:id,bed_id'
            ])
            ->whereIn('status', [0, 1])
            ->orderBy('id', 'DESC')
            ->get();
            return view('ipd/bed_master',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function bed_master_status(Request $request,$id)
    {
        $row = Bed_master::where(['id'=>$id])->first();
        // if($row->status==1)
        // {
        //     Bed_master::where(['id'=>$id])->update(['status'=>0]);
        //     $response = "error";
        //     $message = "Floor Master Inactive Successfully.";
        // }
        // if($row->status==0)
        // {
        //     Bed_master::where(['id'=>$id])->update(['status'=>1]);
        //     $response = "success";
        //     $message = "Floor Master Active Successfully.";
        // }
        return redirect()->back()->with($response,$message);
    }
    function update_bed_master(Request $request,$id)
    {
        $page_data = array("page_title" => "Bed Master", "page_url" => "ipd/bed-master","update_url"=>"ipd/bed-master/update/".$id);
        if($post_data = $request->all())
        {
            $ipd_qry = DB::table('ipd_consultations')->where(['bed_id'=>$id,'status'=>1])->first();
            if($ipd_qry)
            {
                return redirect()->back()->with("error","Patient alredy admitted in this bed, Kindly update this bed after discharge patient.");
            }
            else
            {

                
                $request->validate([
                    'floor_id'  => 'required',
                    'sub_ward_id'  => 'required',
                    'bed_number'  => 'required',
                    'unit_id'  => 'required',
                ]);
                //////////  update data //////////
                $status = @$post_data['status'] ? 1 : 2;
                $db['floor_master_id'] = $post_data['floor_id'];
                $db['sub_ward_id'] = $post_data['sub_ward_id'];
                $db['bed_number'] = $post_data['bed_number'];
                $db['unit_id'] = $post_data['unit_id'];
                $db['external'] = @$post_data['external'];
                $db['status'] = $status;
                Bed_master::where('id',$id)->update($db);
                return redirect('/ipd/bed-master')->with('success',$page_data['page_title'].' Update Successfully.');
            }
        }
        else
        {
            $results = Bed_master::whereIn('status',[0,1])->orderBy('id','DESC')->get();
            $row = Bed_master::where('id',$id)->first();
            return view('ipd/bed_master',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function delete_bed_master(Request $request,$id)
    {
        Bed_master::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "Bed Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    ################################################
    ########## function for floor management
    function floor_management(Request $request)
    {
        $page_data = array("page_title" => "Floor Management", "page_url" => "ipd/floor-management");
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                
            ]);
            //////////  insert data //////////
            $db = new Floor_master;
            $db->name = $post_data['name'];
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        }
        else
        {
            $results = Floor_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
            return view('ipd/floor_management',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    
}
