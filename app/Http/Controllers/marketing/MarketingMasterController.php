<?php

namespace App\Http\Controllers\marketing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Referral_by_master;


class MarketingMasterController extends Controller
{
    function get_referral_doctor_by_proid(Request $request)
    {
        $data = $request->all();
        $results = Referral_by_master::where(['status'=>1,'marketing_pro_id'=>$request->pro_id])->orderBy('name','DESC')->get();
        $output='';
        if(count($results)>0)
        {
            $output .= '<option value="">~~ Select One ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option data-mobile="'.$result->mobile.'" data-rowId="'.$request->row.'" value="'.$result->id.'">'.strtoupper($result->name).'</option>';
            }
        }
        else
        {
            $output .= '<option value="">No Data Found!</option>';
        }
        return json_encode($output);
    }
}
