<?php

namespace App\Http\Controllers\marketing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Marketing\{
    MarketingProMaster,
    MarketingCompanyWiseDoctorCommission
};
use App\Models\Admin\{
    TPA_Master,
    Billing_head_master
};
use Illuminate\Support\Str;
use App\Models\Referral_by_master;

class MasterController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
    }
    function manageMarketingPro(Request $request)
    {
        $page_data = get_current_page_data();
        if($postData = $request->post())
        {
            $qry = MarketingProMaster::query();
            if($postData['name'] != '')
            {
                $qry->where(['name'=>$postData['name']]);
            }
            if($postData['mobile'] != '')
            {
                $qry->where(['mobile_no'=>$postData['mobile']]);
            }
            if($postData['email'] != '')
            {
                $qry->where(['email_id'=>$postData['email']]);
            }
            $results = $qry->whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
            return view('marketing/manageMarketingPro',['results'=>$results,'page_data'=>$page_data,'postData'=>$postData]);
        }
        else
        {
            $results = MarketingProMaster::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
            return view('marketing/manageMarketingPro',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function storeMarketingPro(Request $request)
    {
        if($post_data = $request->all())
        {
            $page_data = get_current_page_data();
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                'mobile'  => 'required',
                'address'  => 'required',
                'country_id'  => 'required',
                'state_id'  => 'required',
                'city_id'  => 'required',
                'email_id'  => 'required',
            ]);
            $total_rows = MarketingProMaster::get();
            $date = date("dmY");
            $total_tpa = count(@$total_rows); 
            //////////  insert data //////////
            $db = new MarketingProMaster;
            $db->type = 'internal';
            $db->code = $date.'/'.($total_tpa + 1);
            $db->name = $post_data['name'];
            $db->address = $post_data['address'];
            $db->country_id = $post_data['country_id'];
            $db->state_id = $post_data['state_id'];
            $db->city_id = $post_data['city_id'];
            $db->fax_number = $post_data['fax'];
            $db->email_id = $post_data['email_id'];
            $db->phone_no = $post_data['phone'];
            $db->mobile_no = $post_data['mobile'];
            $db->timestamp = time();
            $db->save();
            return redirect()->back()->with('success',$page_data['page_title'].' Added Successfully.');
        } 
    }
    function MarketingProStatus(Request $request,$id)
    {
        $row = MarketingProMaster::where(['id'=>$id])->first();
        if($row->status==1)
        {
            MarketingProMaster::where(['id'=>$id])->update(['status'=>0]);
            $response = "error";
            $message = "TPA MAster Inactive Successfully.";
        }
        if($row->status==0)
        {
            MarketingProMaster::where(['id'=>$id])->update(['status'=>1]);
            $response = "success";
            $message = "TPA MAster Active Successfully.";
        }
        return redirect()->back()->with($response,$message);
    }
    function MarketingProDelete(Request $request,$id)
    {
        MarketingProMaster::where(['id'=>$id])->update(['status'=>2]);
        $response = "success";
        $message = "TPA Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function MarketingProUpdate(Request $request,$id)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required',
                'mobile'  => 'required',
                'address'  => 'required',
                'country_id'  => 'required',
                'state_id'  => 'required',
                'city_id'  => 'required',
                'email_id'  => 'required',
            ]);
            //////////  update data //////////
            $db['name'] = $post_data['name'];
            $db['address'] = $post_data['address'];
            $db['country_id'] = $post_data['country_id'];
            $db['state_id'] = $post_data['state_id'];
            $db['city_id'] = $post_data['city_id'];
            $db['fax_number'] = $post_data['fax'];
            $db['email_id'] = $post_data['email_id'];
            $db['phone_no'] = $post_data['phone'];
            $db['mobile_no'] = $post_data['mobile'];
            MarketingProMaster::where('id',$id)->update($db);
            return redirect()->back()->with('success',$page_data['page_title'].' Update Successfully.');
        }
        else
        {
            $results = MarketingProMaster::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
            $row = MarketingProMaster::where('id',$id)->first();
            return view('marketing/manageMarketingPro',['row'=>$row,'results'=>$results,'id'=>$id,'page_data'=>$page_data]);
        }
        
    }
    function marketingAssignPro(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $results = Referral_by_master::where('status',1)->orderBy('id','DESC')->get();
        return view('marketing/marketingAssignPro',['results'=>$results,'page_data'=>$page_data]);
    }
    function updateAssignPro(Request $request)
    {
        if($postData = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'pro_id'  => 'required',
                'referral_id'  => 'required',
            ]);
            Referral_by_master::where('id',$postData['referral_id'])->update(['marketing_pro_id'=>$postData['pro_id']]);
            return redirect()->back()->with('success','PRO Update Successfully.');
        }
        
    }
    function company_list_for_doctor_commission(Request $request)
    {
        $page_data = get_current_page_data();
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
        return view('marketing/master/company_list_for_doctor_commission',['results'=>$results,'page_data'=>$page_data]);
    }
    function company_wise_doctor_commission(Request $request,$tpa_id)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = TPA_Master::where('id',$tpa_id)->first();
        $page_data['commission'] = MarketingCompanyWiseDoctorCommission::where(['tpa_master_id'=>$page_data['row']->id])->first();
        if($post_data = $request->post())
        {
            // dd($request->post());
            if( $page_data['commission'])
            {
                $UpData['medicine'] = (@$post_data['medicine']) ? 1 : 0;
                $UpData['implant'] = (@$post_data['implant']) ? 1 : 0;
                $UpData['paid_free_status'] = (@$post_data['paid_free_status']=='Paid') ? 'Paid' : 'Free';
                $UpData['commission_percent'] = (@$post_data['commission_percent']) ? $post_data['commission_percent'] : 0;
                MarketingCompanyWiseDoctorCommission::where(['tpa_master_id'=>$page_data['row']->id,'id'=>$page_data['commission']->id])->update($UpData);

            }
            else
            {
                $ins = new MarketingCompanyWiseDoctorCommission;
                $ins->uid = Str::uuid()->toString();
                $ins->tpa_master_id = $tpa_id;
                $ins->medicine = (@$post_data['medicine']==true) ? 1 : 0;
                $ins->implant = (@$post_data['implant']==true) ? 1 : 0;
                $ins->paid_free_status = (@$post_data['paid_free_status']=='Paid') ? 'Paid' : 'Free';
                $ins->commission_percent = (@$post_data['commission_percent']==true) ? $post_data['commission_percent'] : 0;
                $ins->save();
            }
            return redirect()->back()->with('success','Data Update Successfully.');

        }
        return view('marketing/master/company_wise_doctor_commission',['page_data'=>$page_data]);
    }
}
