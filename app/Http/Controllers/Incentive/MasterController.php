<?php

namespace App\Http\Controllers\Incentive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\Admin\{
    TPA_Master,
    Billing_head_master
};
use App\Models\Incentive\{
    Incentive_incentive_master,
};
class MasterController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
    }
    function company_list_for_incentive(Request $request)
    {
        $page_data = get_current_page_data();
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
        return view('incentive/master/company_list_for_incentive',['results'=>$results,'page_data'=>$page_data]);
    }
    function company_wise_incentive(Request $request,$tpa_id)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            for($i=0; $i<count($post_data['incentive_for']); $i++)
            {
                if($post_data['incentive_for'][$i]=='hospital')
                {
                    $permission_status = (@$post_data['hospital_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='pharmacy')
                {
                    $permission_status = (@$post_data['pharmacy_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='implant')
                {
                    $permission_status = (@$post_data['implant_service_'.$i]) ? 1 : 0;
                }
                if($post_data['incentive_for'][$i]=='free_paid')
                {
                    $permission_status = (@$post_data['free_paid_service_'.$i]) ? 1 : 0;
                }
                $qry = Incentive_incentive_master::where(['company_id'=>$tpa_id,'incentive_for'=>$post_data['incentive_for'][$i]])->first();
                if($qry)
                {
                    Incentive_incentive_master::where(['company_id'=>$tpa_id,'incentive_for'=>$post_data['incentive_for'][$i],'id'=>$qry->id])->update(['permission_status'=>$permission_status]);
                }
                else
                {
                    $ins = new Incentive_incentive_master;
                    $ins->uid = Str::uuid()->toString();
                    $ins->order_id = time().$i;
                    $ins->company_id = $tpa_id;
                    $ins->billing_head_id = '';
                    $ins->incentive_for = $post_data['incentive_for'][$i];
                    $ins->permission_status = $permission_status;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->status = 1;
                    $ins->time_stamps = time();
                    $ins->save();
                }
            }
            return redirect()->back()->with('success','Data Update Successfully.');
            
        }
        

        $page_data['row'] = TPA_Master::where('id',$tpa_id)->first();
        $page_data['incentives'] = Incentive_incentive_master::where(['company_id'=>$page_data['row']->id])->get();
        // dd($page_data['incentives'][0]->incentive_for,permission_status);
        return view('incentive/master/company_wise_incentive',['page_data'=>$page_data]);

    }
}
