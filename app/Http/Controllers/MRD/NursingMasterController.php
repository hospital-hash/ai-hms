<?php

namespace App\Http\Controllers\MRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MRD\NursingCareSubWardRight;
use App\Models\IPD\Sub_ward;

class NursingMasterController extends Controller
{
    private $basePath = 'mrd/nursingCare/';

    function subWardWiseRight()
    {
        return view($this->basePath.__FUNCTION__);
    }
    function ipdSubWards(Request $request)
    {
        if($post_data = $request->post())
        {
            $results = Sub_ward::where('status','!=',2)->orderBy('id','DESC')->get();
            $output = ''; $i=1;
            foreach($results as $result)
            {
                $row = NursingCareSubWardRight::where(['user_id'=>$post_data['request_data']['request_id'],'sub_ward_id'=>$result->id])->first();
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
                    <td><input type="checkbox" '.$checked.' name="sub_ward_id[]" value="'.$result->id.'"></td>
                    <td>'.$i++.'</td>
                    <td>'.@$result->name.'</td>
                </tr>
                ';
            }
            echo $output;
        }
    }
    function storeSubWardWiseRight(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'user_id'  => 'required',
            ]);
            NursingCareSubWardRight::where(['user_id'=>$post_data['user_id']])->delete();
            if(@$post_data['sub_ward_id']!='')
            {
                
                for($i=0; $i<count($post_data['sub_ward_id']); $i++)
                {
                    $db = new NursingCareSubWardRight;
                    $db->user_id = $post_data['user_id'];
                    $db->sub_ward_id = @$post_data['sub_ward_id'][$i];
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
