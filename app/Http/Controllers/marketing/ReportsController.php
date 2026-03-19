<?php

namespace App\Http\Controllers\marketing;
use App\Http\Controllers\HospitalController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IPD\IPD_Consultation;
use App\Models\Marketing\{
    MarketingProMaster,
    MarketingOpdIpdReferralCommission
};
use App\Models\Referral_by_master;
use Db;

error_reporting(0);
class ReportsController extends Controller
{
    function levelOneOpdIpdReport(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['pro_master_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $referral = DB::table('referral_by_masters')->select('id','name','member_code')->where(['member_code'=>$post_data['referred_by_master_id']])->first();
                $consult->where(['referral_master_id'=>$referral->id]);
            }
            if($post_data['user_id'] != '')
            {
                $consult->where(['level_one_user_id'=>$post_data['user_id']]);
            }
            if($post_data['status'] != '')
            {
                $consult->where(['level_one_status'=>$post_data['status']]);
            }
            $results = $consult->whereBetween('discharge_date',[$from_date,$to_date])->get();
            return view('marketing/reports/levelOneOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();$services = array();
            return view('marketing/reports/levelOneOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function levelTwoOpdIpdReport(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['pro_master_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $referral = DB::table('referral_by_masters')->select('id','name','member_code')->where(['member_code'=>$post_data['referred_by_master_id']])->first();
                $consult->where(['referral_master_id'=>$referral->id]);
            }
            if($post_data['user_id'] != '')
            {
                $consult->where(['level_two_user_id'=>$post_data['user_id']]);
            }
            if($post_data['status'] != '')
            {
                $consult->where(['level_two_status'=>$post_data['status']]);
            }
            $results = $consult->whereBetween('discharge_date',[$from_date,$to_date])->where(['level_one_status'=>'accept'])->get();
            return view('marketing/reports/levelTwoOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();$services = array();
            return view('marketing/reports/levelTwoOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function levelThreeOpdIpdReport(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['pro_master_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $referral = DB::table('referral_by_masters')->select('id','name','member_code')->where(['member_code'=>$post_data['referred_by_master_id']])->first();
                $consult->where(['referral_master_id'=>$referral->id]);
            }
            if($post_data['user_id'] != '')
            {
                $consult->where(['level_three_user_id'=>$post_data['user_id']]);
            }
            if($post_data['status'] != '')
            {
                $consult->where(['level_three_status'=>$post_data['status']]);
            }
            $results = $consult->whereBetween('discharge_date',[$from_date,$to_date])->where(['level_one_status'=>'accept','level_two_status'=>'accept'])->get();
            return view('marketing/reports/levelThreeOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();$services = array();
            return view('marketing/reports/levelThreeOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function levelFourOpdIpdReport(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['pro_master_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $referral = DB::table('referral_by_masters')->select('id','name','member_code')->where(['member_code'=>$post_data['referred_by_master_id']])->first();
                $consult->where(['referral_master_id'=>$referral->id]);
            }
            if($post_data['user_id'] != '')
            {
                $consult->where(['level_four_user_id'=>$post_data['user_id']]);
            }
            if($post_data['status'] != '')
            {
                $consult->where(['level_four_status'=>$post_data['status']]);
            }
            $results = $consult->whereBetween('discharge_date',[$from_date,$to_date])->where(['level_one_status'=>'accept','level_two_status'=>'accept','level_three_status'=>'accept'])->get();
            return view('marketing/reports/levelFourOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();$services = array();
            return view('marketing/reports/levelFourOpdIpdReport',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function doctor_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['referral'] = DB::table('referral_by_masters');
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // dd($post_data);//whereBetween('created_at',[$from_date,$to_date])->
            if($post_data['referral_by_master_id']!=null)
            {
                $page_data['referral']->where(['referral'=>$post_data['referral_by_master_id']]);
            }
            $page_data['referral'] = $page_data['referral']->select('id','name','status')->orderBy('name')->where('status',1)->get();
            
            $page_data['results'] = [];
            foreach($page_data['referral'] as $referral)
            {
                // all ipd records as per department id
                $commissions = DB::table('marketing_opd_ipd_referral_commissions')->select('id','referral_master_id','referral_master_name','marketing_pro_id','marketing_pro_name','uhid','ipid_opid','total_amount','paid_amount','refund_amount','discount_percent','discount_amount','outstanding_amount','commission_percent','commission_amount','net_commission_amount')->where(['referral_master_id'=>$referral->id,'level_four_status'=>'accept'])->whereBetween('created_at',[$from_date,$to_date])->get();
                $total_bill_amount=0;$total_bill_discount=0;$total_bill_paid=0;$total_bill_commission_amt=0;
                foreach($commissions as $commission)
                {
                    if($referral->id==$commission->referral_master_id)
                    {
                        $ipd_bill_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($commission->ipid_opid, $commission->uhid);
                        $total_bill_amount += $ipd_bill_detail['totalHospitalServiceCharge'] + $ipd_bill_detail['totalPharmacyCharge'] + $ipd_bill_detail['totalPackageCharge'];
                        $total_bill_discount += $ipd_bill_detail['totalHospitalDiscount'] + $ipd_bill_detail['totalPharmacyDiscountAmt'];
                        $total_bill_paid += $ipd_bill_detail['totalPaidAmount'];
                        $total_bill_commission_amt += $commission->net_commission_amount;
                    }
                }
            
                
                $page_data['results'][] = [
                    'referral'=>@$referral->name,
                    'total_count'=>count($commissions),
                    'total_bill_amount'=>@$total_bill_amount,
                    'total_bill_discount'=>@$total_bill_discount,
                    'total_bill_paid'=>@$total_bill_paid,
                    'total_bill_commission_amt'=>@$total_bill_commission_amt,
                ];
            }
            return view('marketing/reports/doctor_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('marketing/reports/doctor_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function pro_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = DB::table('marketing_pro_masters');
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // dd($post_data);//whereBetween('created_at',[$from_date,$to_date])->
            if($post_data['marketing_pro_master_id']!=null)
            {
                $page_data['pro']->where(['id'=>$post_data['marketing_pro_master_id']]);
            }
            $page_data['pro'] = $page_data['pro']->select('id','name','status')->orderBy('name')->where('status',1)->get();
            
            $page_data['results'] = [];
            foreach($page_data['pro'] as $pro)
            {
               
                // all ipd records as per department id
                $commissions = DB::table('marketing_opd_ipd_referral_commissions')->select('id','referral_master_id','referral_master_name','marketing_pro_id','marketing_pro_name','uhid','ipid_opid','total_amount','paid_amount','refund_amount','discount_percent','discount_amount','outstanding_amount','commission_percent','commission_amount','net_commission_amount')->where(['marketing_pro_id'=>$pro->id,'level_four_status'=>'accept'])->whereBetween('created_at',[$from_date,$to_date])->get();
                $total_bill_amount=0;$total_bill_discount=0;$total_bill_paid=0;$total_bill_commission_amt=0;
                foreach($commissions as $commission)
                {
                    if($pro->id==$commission->marketing_pro_id)
                    {
                        $ipd_bill_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($commission->ipid_opid, $commission->uhid);
                        $total_bill_amount += $ipd_bill_detail['totalHospitalServiceCharge'] + $ipd_bill_detail['totalPharmacyCharge'] + $ipd_bill_detail['totalPackageCharge'];
                        $total_bill_discount += $ipd_bill_detail['totalHospitalDiscount'] + $ipd_bill_detail['totalPharmacyDiscountAmt'];
                        $total_bill_paid += $ipd_bill_detail['totalPaidAmount'];
                        $total_bill_commission_amt += $commission->net_commission_amount;
                    }
                }
                
                
                $page_data['results'][] = [
                    'pro'=>@$pro->name,
                    'total_count'=>count($commissions),
                    'total_bill_amount'=>@$total_bill_amount,
                    'total_bill_discount'=>@$total_bill_discount,
                    'total_bill_paid'=>@$total_bill_paid,
                    'total_bill_commission_amt'=>@$total_bill_commission_amt,
                ];
            }
            return view('marketing/reports/pro_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('marketing/reports/pro_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function referralMemebrs(Request $request,$type='')
    {
        $page_data = get_current_page_data();
        $page_data['refType'] = DB::table('referral_types')->where('status',1)->orderBy('name','asc')->get();
        $results = Referral_by_master::whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
        if($postData = $request->post())
        {
            $qry = Referral_by_master::query();
            if($postData['name'] != '')
            {
                $qry->where(['name'=>$postData['name']]);
            }
            if($postData['mobile'] != '')
            {
                $qry->where(['mobile'=>$postData['mobile']]);
            }
            if($postData['email'] != '')
            {
                $qry->where(['email'=>$postData['email']]);
            }
            $results = $qry->whereIn('status',[0,1])->orderBy('name','asc')->paginate(1000);
            return view('marketing/reports/referralMemebrs',['results'=>$results,'page_data'=>$page_data,'postData'=>$postData]);
        }
        else
        {
            return view('marketing/reports/referralMemebrs',['results'=>$results,'page_data'=>$page_data,'type'=>$type]);
        }
        
    }
    function proMemebrs(Request $request)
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
            return view('marketing/reports/proMembers',['results'=>$results,'page_data'=>$page_data,'postData'=>$postData]);
        }
        else
        {
            $results = MarketingProMaster::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(1000);
            return view('marketing/reports/proMembers',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
