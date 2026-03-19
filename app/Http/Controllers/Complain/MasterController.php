<?php

namespace App\Http\Controllers\Complain;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Complain\{
    Complain_type_master,
    Complain_user_complain_write,
};
use App\Models\{
    User,
};

class MasterController extends Controller
{
    protected $viewPath = 'complain';
    function __construct()
    {

    }
    function department_master(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Complain_type_master::whereIn('status',[0,1])->get();
        return view($this->viewPath.'/master/department_master',['page_data'=>$page_data]);
    }
    function store_department_master(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'type_name'  => 'required',
            ]);
            //////////  insert data //////////
            $db = new Complain_type_master;
            $db->uid = Str::uuid()->toString();
            $db->code = get_last_row_increment_number('CTM','complain_type_masters');
            $db->name = $post_data['type_name'];
            $db->department_id	 = 1;
            $db->status = ($post_data['status']==1) ? 1 : 0;
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamps = time(); 
            $db->save();
            return redirect()->back()->with('success','Department Added Successfully.');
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
    function update_department_master(Request $request,$uuid)
    {
        $page_data = get_current_page_data();
        $page_data['results'] = Complain_type_master::whereIn('status',[0,1])->get();
        $page_data['row'] = Complain_type_master::where(['uid'=>$uuid])->first();
        if($post_data = $request->all())
        {
            $request->validate([
                'type_name'  => 'required',
            ]);
            //////////  insert data //////////
            $db['name']	 = $post_data['type_name'];
            Complain_type_master::where(['uid'=>$uuid])->update($db);
            return redirect('complain/master/department-master')->with('success','Data Update Successfully.');
        }
        return view($this->viewPath.'/master/department_master',['page_data'=>$page_data,'uuid'=>$uuid]);
    }

    function user_wise_department_writes(Request $request)
    {
        $page_data = get_current_page_data();
        // Complain_user_complain_write
        $page_data['users'] = User::select('id','name')->where(['status'=>1])->get();
        $page_data['results'] = Complain_type_master::whereIn('status',[0,1])->get();
        return view($this->viewPath.'/master/user_wise_department_writes',['page_data'=>$page_data]);
    }

    function get_department_by_user_id(Request $request)
    {
        if($post_data = $request->post())
        {
            $results = Complain_type_master::where(['status'=>1])->orderBy('id','DESC')->get();
            $output = ''; $i=1;
            foreach($results as $result)
            {
                $row = Complain_user_complain_write::where(['user_id'=>$post_data['request_data']['request_id'],'complain_type_master_id'=>$result->id])->first();
                if($row)
                {
                    $checked = "checked";
                }
                else
                {
                    $checked = '';
                }
                $output .= '
                <tr>
                    <td><input type="checkbox" '.$checked.' name="department_id[]" value="'.$result->id.'"></td>
                    <td>'.$i++.'</td>
                    <td>'.@$result->name.'</td>
                </tr>
                ';
            }
            echo $output;
        }
    }
    
    function store_user_wright_for_complain_master(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'user_id'  => 'required',
            ]);
            Complain_user_complain_write::where(['user_id'=>$post_data['user_id']])->delete();
            if(@$post_data['department_id']!='')
            {
                
                for($i=0; $i<count($post_data['department_id']); $i++)
                {
                    $db = new Complain_user_complain_write;
                    $db->user_id = $post_data['user_id'];
                    $db->complain_type_master_id = @$post_data['department_id'][$i];
                    $db->save();
                }
                return redirect()->back()->with('success','Data Added Successfully.');
            }
            else
            {
                return redirect()->back()->with('success','Data Added Successfully.');
            }
        }
    }
    
}
