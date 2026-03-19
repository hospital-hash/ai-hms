<?php

namespace App\Http\Controllers\Incentive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Incentive\{
    Incentive_doctor_incentive,
    Incentive_doctor_incentive_cart,
};


class ReportController extends Controller
{
    function doctorIncentive(Request $request,$type='')
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            if($type=='monthYear')
            {
                $month = $post_data['month'];
                $year = $post_data['year'];
                $query = Incentive_doctor_incentive::query();
            
                if($post_data['doctor_id'] != '')
                {
                    $query->where(['doctor_id'=>$post_data['doctor_id']]);
                }
                $results = $query->where(['month'=>$month,'year'=>$year])->where('incentive_status','!=','reject')->orderBy('id','DESC')->get();
            }
            else
            {
                $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
                $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
                $query = Incentive_doctor_incentive::query();
            
                if($post_data['doctor_id'] != '')
                {
                    $query->where(['doctor_id'=>$post_data['doctor_id']]);
                }
                $results = $query->whereBetween('created_at',[$from_date,$to_date])->where('incentive_status','!=','reject')->orderBy('id','DESC')->get();
            } 
            return view('incentive/reports/doctorIncentive',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'type'=>$type]);
        }
        else
        {
            $results =array();
            return view('incentive/reports/doctorIncentive',['results'=>$results,'page_data'=>$page_data,'type'=>$type]);
        }
    }
}
