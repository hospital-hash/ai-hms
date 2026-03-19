<?php

namespace App\Http\Controllers\Hospital;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Hospital\{
    Hospital_room_master,
};
use Illuminate\Support\Str;
use DB;

class MasterController extends Controller
{
    function hospital_room_master(Request $request,$type)
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Hospital_room_master::where(['room_for'=>$type])->whereIn('status',[0,1,3])->get();
        return view('hospital/master/hospital_room_master',['type'=>$type,'page_data'=>$page_data]);
    }
    function store_hospital_room_master(Request $request,$type)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                // 'room_name'  => 'required',
                'room_number'  => 'required',
                'room_floor'  => 'required',
                // 'department_id'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Hospital_room_master;
            $db->uid = Str::uuid()->toString();
            $db->room_for = $type;
            $db->room_name	 = $post_data['room_number'];
            $db->room_number = $post_data['room_number'];
            $db->floor = $post_data['room_floor'];
            $db->department_id = 1;//$post_data['department_id'];
            $db->department_name = get_hospital_sub_department_by_id(1)->name;
            $db->service_head_id = $post_data['service_head_id'];
            $db->service_head_name = get_service_head($post_data['service_head_id'])->name;
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamps = time(); 
            $db->status = 1; 
            $db->save();
            return redirect()->back()->with('success','Room Added Successfully.');
        }
    }
    function tpa_master_status(Request $request,$id)
    {
        $row = TPA_Master::where(['id'=>$id])->first();
        if($row->status==1)
        {
            TPA_Master::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "TPA MAster Inactive Successfully.";
        }
        if($row->status==0)
        {
            TPA_Master::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "TPA MAster Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function delete_hospital_room_master(Request $request,$type,$uuid)
    {
        Hospital_room_master::where(['room_for'=>$type,'uid'=>$uuid])->update(['status'=>2]);
        $response = "success";
        $message = "Room Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function update_hospital_room_master(Request $request,$type,$uuid)
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Hospital_room_master::where(['room_for'=>$type])->whereIn('status',[0,1,3])->get();
        $page_data['row'] = Hospital_room_master::where(['room_for'=>$type,'uid'=>$uuid])->first();
        if($post_data = $request->all())
        {
            $request->validate([
                // 'room_name'  => 'required',
                'room_number'  => 'required',
                'room_floor'  => 'required',
                // 'department_id'  => 'required',
            ]);
            //////////  insert data //////////
            $db['room_name']	 = $post_data['room_number'];
            $db['room_number'] = $post_data['room_number'];
            $db['floor'] = $post_data['room_floor'];
            $db['department_id'] = 1;
            $db['department_name'] = get_hospital_sub_department_by_id(1)->name;
            $db['service_head_id'] = $post_data['service_head_id'];
            $db['service_head_name'] = get_service_head($post_data['service_head_id'])->name;
            Hospital_room_master::where(['room_for'=>$type,'uid'=>$uuid])->update($db);
            return redirect('hospital/master/'.$type.'-room-master')->with('success','Room Update Successfully.');
        }
        return view('hospital/master/hospital_room_master',['type'=>$type,'page_data'=>$page_data,'uuid'=>$uuid]);
        
    }
    function get_soc_service_head_by_name(Request $request)
    {
        $output = '';
        $data = $request->all();
        if($data['sources']=='ot')
        {
            $items = DB::table('service_heads')->where(['status'=>1,'link_services'=>5])->where('name','LIKE','%'.$data['service_head_name'].'%')->limit(20)->get();
        }
        else
        {
            $items = DB::table('service_heads')->where(['status'=>1])->where('name','LIKE','%'.$data['service_head_name'].'%')->limit(20)->get();
        }
        $output .= '
        <ul class="dropdownList" style="list-style-type: none; z-index: 2;background: white; position: absolute;">';
        if(count($items)>0)
        {
            foreach($items as $item)
            {
                $output .= '
                    <li class="dropdown-item">
                        <a href="javascript:void(0)" id="get_service_master_by_service_head_id" class="get_service_master_by_service_head_id" 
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
        $output .= '</ul>';
        
        echo $output;
    }

    function get_services_by_service_head_id_with_search(Request $request)
    {
        $data = $request->all();$output='';
        
        $results = DB::table('service_masters')->where(['service_head_id'=>$data['service_head_id'],'status'=>1])->where('service_name','LIKE','%'.$data['service_master_name'].'%')->limit(20)->get();
        $output .= '
        <ul class="dropdownList" style="list-style-type: none; z-index: 2;background: white; position: absolute;">';
        if(count($results)>0)
        {
            foreach($results as $item)
            {
                $output .= '
                    <li class="dropdown-item">
                        <a href="javascript:void(0)" id="get_service_master_by_name" class="get_service_master_by_name" 
                        data-sm_code="'.$item->sm_code.'" 
                        data-name="'.$item->service_name.'"
                    >'.$item->service_name.'</a>
                    </li>';
            }
        }
        else
        {
            $output .= '<li class="dropdown-item">No Data Found</li>';
        }
        echo $output .= '</ul>';
    }

    function get_doctor_by_doctor_name(Request $request)
    {
        $data = $request->all();$output='';
        $results = DB::table('members')->where(['status'=>1])->where('first_name','LIKE','%'.$data['doctor_name'].'%')->limit(20)->get();
        $output .= '
        <ul class="dropdownList" style="list-style-type: none; z-index: 2;background: white; position: absolute;">';
        if(count($results)>0)
        {
            foreach($results as $item)
            {
                $name = $item->first_name.' '.$item->middle_name.' '.$item->last_name;
                if($data['source']=='anesthesist')
                {
                    $dataUrl = url('ot/ot-anesthesist-doctor-session-data');
                    $output .= '
                        <li class="dropdown-item">
                            <a href="javascript:void(0)" id="anesthesist_doctor_code" data-url="'.$dataUrl.'" data-send_type="add" 
                            data-member_code="'.$item->member_code.'" 
                            data-name="'.$name.'"
                        >'.$name.'</a>
                        </li>';
                }
                if($data['source']=='asistant')
                {
                    $dataUrl = url('ot/ot-asistant-surgeon-doctor-code-session-data');
                    $output .= '
                        <li class="dropdown-item">
                            <a href="javascript:void(0)" id="asistant_surgeon_doctor_code"  data-url="'.$dataUrl.'" data-send_type="add"
                            data-member_code="'.$item->member_code.'" 
                            data-name="'.$name.'"
                        >'.$name.'</a>
                        </li>';
                }
            }
        }
        else
        {
            $output .= '<li class="dropdown-item">No Data Found</li>';
        }
        echo $output .= '</ul>';
    }
}
