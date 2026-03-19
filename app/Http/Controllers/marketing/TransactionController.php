<?php

namespace App\Http\Controllers\marketing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\IPD\IPD_Consultation;
use App\Models\Marketing\{
    MarketingProMaster,
    MarketingOpdIpdReferralCommission
};
use App\Models\Referral_by_master;
use DateTime;

error_reporting(0);
class TransactionController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
    }
    function levelOneOpdIpdReferral(Request $request,$role='')
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::select('id','name')->where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::select('id','name')->where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // $from_date = strtotime($post_data['from_date'].' 00:00:00');
            // $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = IPD_Consultation::query();
            // if($post_data['patient_type'] != '')
            // {
            //     $consult->where(['consultation_type'=>$post_data['patient_type']]);
            // }
            if($post_data['doctor_id'] != '')
            {
                $consult->where(['member_code'=>$post_data['doctor_id']]);
            }
            if($post_data['referral_type_id'] != '')
            {
                $consult->where(['referred_type_id'=>$post_data['referral_type_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $consult->where(['referred_by_id'=>$post_data['referred_by_master_id']]);
            }
             if($post_data['ipid'] != '')
            {
                $consult->where(['ip_id'=>$post_data['ipid']]);
            }
            $consults = $consult->select('ip_id','member_code','company_name','department_id','created_at','update_timestamp','referred_by_id')->whereBetween('created_at',[$from_date,$to_date])->where(['consultation_type'=>'internal'])->get();
            return view('marketing/transaction/levelOneOpdIpdReferral',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data,'role'=>$role]);
        }
        else
        {
            $consults = array();$services = array();
            return view('marketing/transaction/levelOneOpdIpdReferral',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data,'role'=>$role]);
        }
    }
    function storeLevelOneReferral(Request $request)
    {
        if($postData=$request->all())
        {
            $request->validate([
                'pro_id'  => 'required',
                'referral_master_id'  => 'required',
                'level_one_status'  => 'required',
                'uhid'  => 'required',
                'ipid_opid'  => 'required',
            ]);
            $ipdConslt = get_ipd_consultations_selected_row_by_ipid($postData['ipid_opid']);
            if($ipdConslt==true)
            {
                $billNo = $ipdConslt->appointment_number;
                $serviceType = 'ipd';
            }
            $result = MarketingOpdIpdReferralCommission::where(['ipid_opid'=>$postData['ipid_opid']])->first();
            if($result==true)
            {
                return redirect()->back()->with('error','This Ipid or Opid Already Submitted.');
            }
            else
            {
                $qr_code_name = $this->qr_code_name;
                $qrcode=$qr_code_name.'.png';
                $qr_code_path = 'hospital_discount';
                for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                $InsDb = new MarketingOpdIpdReferralCommission;
                $InsDb->receipt_no = global_hospital_receipt_no();
                $InsDb->bill_no = $billNo;
                $InsDb->qr_code = $qrcode;
                $InsDb->referral_master_id = $postData['referral_master_id'];
                $InsDb->referral_master_name = get_referral_by_masters($postData['referral_master_id'])->name;
                $InsDb->marketing_pro_id = $postData['pro_id'];
                $InsDb->marketing_pro_name = get_marketing_pro_master_by_id($postData['pro_id'])->name;
                $InsDb->uhid = $postData['uhid'];
                $InsDb->ipid_opid = $postData['ipid_opid'];
                $InsDb->service_type = $serviceType;
                $InsDb->level_one_status = $postData['level_one_status'];
                $InsDb->level_one_user_id = Auth()->User()->id;
                $InsDb->level_one_user_name = Auth()->User()->name;
                $InsDb->level_one_remarks = $postData['level_one_status'].' By Level One';
                $InsDb->level_one_created_at = date('d-m-Y');
                $InsDb->level_one_time_stamp = time();
                $InsDb->save();
                update_hospital_receipt_no();
                return redirect()->back()->with('success','Referral Updated Successfully.');
            }
        }
    }
    function levelTwoOpdIpdReferral(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::select('id','name')->where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::select('id','name')->where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['ipid'] != '')
            {
                $consult->where(['ipid_opid'=>$post_data['ipid']]);
            }
            if($post_data['marketing_pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['marketing_pro_master_id']]);
            }
            $results = $consult->where(['level_one_status'=>'accept'])->where('level_two_status','=',null)->get();
            return view('marketing/transaction/levelTwoOpdIpdReferral',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = MarketingOpdIpdReferralCommission::where(['level_one_status'=>'accept'])->where('level_two_status','=',null)->get();
            $services = array();
            return view('marketing/transaction/levelTwoOpdIpdReferral',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function storeLevelTwoReferral(Request $request)
    {
        if($postData=$request->all())
        {            
            if(@$postData['selected_rows'])
            {
                for($i=0; $i<count($postData['selected_rows']); $i++)
                {
                    
                    $selected_row = $postData['selected_rows'][$i];
                    $ipid_opid = $postData['ipid_opid'][$selected_row];
                    $uhid = $postData['uhid'][$selected_row];
                    $pro_id = $postData['pro_id'][$selected_row];
                    $referral_master_id = $postData['referral_master_id'][$selected_row];
                    $level_two_status = $postData['level_two_status'][$selected_row];
                    $refComId = $postData['refComId'][$selected_row];
                    $ipdConslt = get_ipd_consultations_selected_row_by_ipid($postData['ipid_opid'][$selected_row]);
                    
                    $UpDb['admission_date'] = $ipdConslt->created_at;
                    $UpDb['discharge_date'] = $ipdConslt->update_timestamp;
                    $UpDb['referral_master_id'] = $referral_master_id;
                    $UpDb['referral_master_name'] = get_referral_by_masters($referral_master_id)->name;
                    $UpDb['marketing_pro_id'] = $pro_id;
                    $UpDb['marketing_pro_name'] = get_marketing_pro_master_by_id($pro_id)->name;
                    $UpDb['level_two_status'] = $level_two_status;
                    $UpDb['level_two_user_id'] = Auth()->User()->id;
                    $UpDb['level_two_user_name'] = Auth()->User()->name;
                    $UpDb['level_two_remarks'] = $level_two_status.' By Level Two';
                    $UpDb['level_two_created_at'] = date('d-m-Y');
                    $UpDb['level_two_time_stamp'] = time();
                    MarketingOpdIpdReferralCommission::where(['id'=>$refComId])->update($UpDb);
                    $mobile = get_referral_by_masters($referral_master_id)->name;
                    $msg = "Dear Dr.".$referral_doctor_name."We have received your referral pt. $ipid_opid. He/she has been admitted under at united medicity UNIRMS";
                    send_mobile_sms($mobile,$msg);
                }
                return redirect()->back()->with('success','Referral Updated Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','No Item Selected Yet.');
            }
        }
    }
    function levelThreeOpdIpdReferral(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::select('id','name')->where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::select('id','name')->where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $consult = MarketingOpdIpdReferralCommission::query();
            if($post_data['ipid'] != '')
            {
                $consult->where(['ipid_opid'=>$post_data['ipid']]);
            }
            if($post_data['marketing_pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['marketing_pro_master_id']]);
            }
            $results = $consult->where(['level_two_status'=>'accept'])->where('level_three_status','=',null)->get();
            return view('marketing/transaction/levelThreeOpdIpdReferral',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = MarketingOpdIpdReferralCommission::where(['level_two_status'=>'accept'])->where('level_three_status','=',null)->get();
            $services = array();
            return view('marketing/transaction/levelThreeOpdIpdReferral',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function storeLevelThreeReferral(Request $request)
    {
        if($postData=$request->all())
        {            
            if(count($postData['selected_rows'])>0)
            {
                
                for($i=0; $i<count($postData['selected_rows']); $i++)
                {
                    $selected_row = $postData['selected_rows'][$i];
                    $ipid = $postData['ipid_opid'][$selected_row];
                    $uhid = $postData['uhid'][$selected_row];
                    $pro_id = $postData['pro_id'][$selected_row];
                    $referral_master_id = $postData['referral_master_id'][$selected_row];
                    $level_three_status = $postData['level_three_status'][$selected_row];
                    $commission_amt = $postData['commission_amt'][$selected_row];
                    $refComId = $postData['refComId'][$selected_row];

                    $ipd_bill = get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid);
                    
                    
                    $UpDb['referral_master_name'] = get_referral_by_masters($referral_master_id)->name;
                    $UpDb['marketing_pro_id'] = $pro_id;
                    $UpDb['marketing_pro_name'] = get_marketing_pro_master_by_id($pro_id)->name;
                    $UpDb['total_amount'] = $ipd_bill['totalNetCharge'];
                    $UpDb['paid_amount'] = $ipd_bill['totalPaidAmount'];;
                    $UpDb['refund_amount'] = $ipd_bill['totalRefundAmount'];;
                    $UpDb['discount_percent'] = '';
                    $UpDb['discount_amount'] = $ipd_bill['totalHospitalDiscount'] + $ipd_bill['totalPharmacyDiscountAmt'];
                    $UpDb['outstanding_amount'] = $ipd_bill['totalDueAmount'];;
                    $UpDb['commission_percent'] = 'fixed';
                    $UpDb['commission_amount'] = $commission_amt;
                    $UpDb['net_commission_amount'] = $commission_amt;
                    $UpDb['level_three_status'] = $level_three_status;
                    $UpDb['level_three_user_id'] = Auth()->User()->id;
                    $UpDb['level_three_user_name'] = Auth()->User()->name;
                    $UpDb['level_three_remarks'] = $level_three_status.' By Level Three';
                    $UpDb['level_three_created_at'] = date('d-m-Y');
                    $UpDb['level_three_time_stamp'] = time();
                    MarketingOpdIpdReferralCommission::where(['id'=>$refComId])->update($UpDb);
                }
                return redirect()->back()->with('success','Referral Updated Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','No Item Selected Yet.');
            }
        }
    }
    function levelFourOpdIpdReferral(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::select('id','name')->where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::select('id','name')->where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            $consult = MarketingOpdIpdReferralCommission::query();
             if($post_data['ipid'] != '')
            {
                $consult->where(['ipid_opid'=>$post_data['ipid']]);
            }
            if($post_data['marketing_pro_master_id'] != '')
            {
                $consult->where(['marketing_pro_id'=>$post_data['marketing_pro_master_id']]);
            }
            $results = $consult->where(['level_three_status'=>'accept'])->get();
            return view('marketing/transaction/levelFourOpdIpdReferral',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = MarketingOpdIpdReferralCommission::where(['level_three_status'=>'accept'])->where('level_four_status','=',null)->get();
            $services = array();
            return view('marketing/transaction/levelFourOpdIpdReferral',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function storeLevelFourReferral(Request $request)
    {
        if($postData=$request->all())
        {            
            if(count($postData['selected_rows'])>0)
            {
                for($i=0; $i<count($postData['selected_rows']); $i++)
                {
                    $selected_row = $postData['selected_rows'][$i];
                    $uhid = $postData['ipid_opid'][$selected_row];
                    $uhid = $postData['uhid'][$selected_row];
                    $pro_id = $postData['pro_id'][$selected_row];
                    $referral_master_id = $postData['referral_master_id'][$selected_row];
                    $level_four_status = $postData['level_four_status'][$selected_row];
                    $commission_amt = $postData['commission_amt'][$selected_row];
                    $refComId = $postData['refComId'][$selected_row];
                    
                   
                    $UpDb['referral_master_id'] = $referral_master_id;
                    $UpDb['referral_master_name'] = get_referral_by_masters($referral_master_id)->name;
                    $UpDb['marketing_pro_id'] = $pro_id;
                    $UpDb['marketing_pro_name'] = get_marketing_pro_master_by_id($pro_id)->name;
                    $UpDb['net_commission_amount'] = $commission_amt;
                    $UpDb['level_four_status'] = $level_four_status;
                    $UpDb['level_four_user_id'] = Auth()->User()->id;
                    $UpDb['level_four_user_name'] = Auth()->User()->name;
                    $UpDb['level_four_remarks'] = $level_four_status.' By Level Four';
                    $UpDb['level_four_created_at'] = date('d-m-Y');
                    $UpDb['level_four_time_stamp'] = time();
                    MarketingOpdIpdReferralCommission::where(['id'=>$refComId])->update($UpDb);
                }
                return redirect()->back()->with('success','Referral Updated Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','No Item Selected Yet.');
            }
        }
    }
    
}
