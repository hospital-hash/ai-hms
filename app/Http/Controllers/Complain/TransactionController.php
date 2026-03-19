<?php

namespace App\Http\Controllers\Complain;

use App\Http\Controllers\Complain\MaintenanceMasterController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

use App\Models\Complain\{
    Complain_type_master,
    Complain_ticket,
    Complain_ticket_response,
    Complain_user_complain_write
};

error_reporting(0);
class TransactionController extends MaintenanceMasterController
{
    protected $viewPath = 'complain/transaction';
    function __construct()
    {
        
    }
    function manage_complain(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['complainTypes'] = Complain_type_master::where('status',1)->get();
        $page_data['results'] = Complain_ticket::where(['from_user_id'=>Auth()->User()->id])->whereIn('status',[0,1,2,3])->get();
        return view($this->viewPath.'/manage_complain',['page_data'=>$page_data]);
    }
    function store_manage_complain(Request $request)
    {
        if($post_data = $request->all())
        {
            //////////  form validation //////////
            $validator = Validator::make($request->all(), [
                'compain_title' => 'required',
                'complain_type'  => 'required',
                'intra_store_department_id'  => 'required',
                'complain_description'  => 'required',
                // 'compain_image' => 'image|mimes:jpeg,jpg,png|max:2048',
            ]);
            ########## if validation fails then show error message
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator);
            }
           
            $request_file = $request->file('compain_image');
            if($request->hasFile('compain_image'))
            {
                $file_name_compain_image = mt_rand(00,99).time().$request_file->getClientOriginalName();
                $path = website_setting()->assets.'/complain/';
                $width = '';
                $height = '';
                upload_image($request_file, $file_name_compain_image, $path,$width,$height);
            }
            else
            {
                $file_name_compain_image = '';
            }
            $location = $post_data['compain_title'];
            //////////  insert data //////////
            $ticketNo = 'CTN'.time();
            $db = new Complain_ticket;
            $db->uid = Str::uuid()->toString();
            $db->ticket_no = $ticketNo;//get_last_row_increment_number('CTNO','complain_tickets');
            $db->complain_type_master_id = $post_data['complain_type'];
            $db->ph_intra_store_id = $post_data['intra_store_department_id'];
            $db->to_user_id = $post_data['to_user_id'];
            $db->from_user_id = Auth()->User()->id;
            $db->title = $post_data['compain_title'];
            $db->description = $post_data['complain_description'];
            $db->complain_image = $file_name_compain_image;
            $db->to_user_id = $post_data['to_user_id'];
            $db->status = 0;
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamps = time(); 
            $db->save();
            ##### send sms to department users
            $users = self::getUsersAsPerComplainTypeMasterById($post_data['complain_type']);
            foreach($users as $user)
            {
                $send_name = Auth()->User()->name;
                $userDtl = get_user_by_id_with_selected_column($user['user_id']);
                $username = $userDtl->name;
                $usermobile = $userDtl->mobile;
                $departmentName = get_ph_intra_store_by_id($post_data['intra_store_department_id'])->name;
                $complainLocation = $post_data['compain_title'];
                // $sms = "Maintenance log User ".$username." Location ".$location." Brief https://umc.hospicares.in/comp/trxn/my-comp UNIRMS";
                // $sms = "Maintenance log ".$send_name." user location brief https://umc.hospicares.in/comp/trxn/my-comp UNIRMS";
                $sms = "Dear $username you have a complaint from $send_name By $departmentName complaint Id $ticketNo location: $complainLocation for more details click here: https://umc.hospicares.in/comp/trxn/my-comp UNIRMS";
                send_mobile_sms($usermobile,$sms);
            }
            return redirect()->back()->with('success','Complain Added Successfully.');
        }
    }
    function my_complains(Request $request)
    {
        $page_data = get_current_page_data();
        $querys = Complain_ticket::where(['status'=>0])->get();
        if($querys==true)
        {
            foreach($querys as $query)
            {
                $users = self::getUsersAsPerComplainTypeMasterById($query->complain_type_master_id);
                foreach($users as $user)
                {
                    Complain_ticket::where(['status'=>0,'id'=>$query->id])->update(['status'=>1,'to_user_id'=>$user['user_id']]);
                }
            }
            // $users = self::getUsersAsPerComplainTypeMasterById($post_data['complain_type']);
            // foreach($users as $user)
            // {
            //     $send_name = Auth()->User()->name;
            //     $userDtl = get_user_by_id_with_selected_column($user['user_id']);
            //     $username = $userDtl->name;
            //     $usermobile = $userDtl->mobile;
            //     // $sms = "Maintenance log User ".$username." Location ".$location." Brief https://umc.hospicares.in/comp/trxn/my-comp UNIRMS";
            //     // $sms = "Maintenance log ".$send_name." user location brief https://umc.hospicares.in/comp/trxn/my-comp UNIRMS";
            //     $department = get_ph_intra_store_by_id($post_data['intra_store_department_id'])->name;
            //     $sms = "Dear ".$send_name." Your complaint ID ".$complain_row_id.". Has been Generated in ".$department." Department. brief https://umc.hospicares.in/comp/trxn/my-comp UNIRMS";
            //     send_mobile_sms($usermobile,$sms);
            // }
        }
        $page_data['results'] = Complain_ticket::with('complainTicketResponse')->where(['to_user_id'=>Auth()->User()->id])->whereIn('status',[1,2,3])->get();
        return view($this->viewPath.'/my_complains',['page_data'=>$page_data]);
    }
    function my_compain_details(Request $request)
    {
        $data = $request->all(['request_data']);
        $row = Complain_ticket::with(['complainTicketResponse'])->where(['id'=>$data['request_data']['request_id']])->first();
        $output = '<input type="hidden" name="complain_ticket_id" value="'.$row->id.'">';
        // if($data['request_data']['response_status']=='requested')
        $output .= '
            <div class="container darker">
                <img src="/w3images/avatar_g2.jpg" alt="'.get_user_by_id_with_selected_column($row->from_user_id)->name.'" class="right" style="width:100%;">
                <p>'.$row->title.'<br>'.$row->description.'</p>
                <span class="time-left">'.$row->created_at.'</span>
            </div>
        ';
        $counter=0;
        $form_status= ($row->status!=3) ? "show" : 'hide';
        $permamentStatus = ($row->status==2) ? "show" : 'hide';
        
        foreach($row['complainTicketResponse'] as $result)
        {
            $responseStatus = ($result->status==1) ? 'Temporary' : 'Permanent';
            $output .= '
                <div class="container">
                    <img src="/w3images/bandmember.jpg" alt="'.get_user_by_id_with_selected_column($result->from_user_id)->name.'" style="width:100%;">
                    <p>'.$result->remkars.'</p>
                    <span class="time-right">'.$responseStatus.' - '.$result->created_at.'</span>
                </div>
            ';
            // if($counter == (count($row['complainTicketResponse']) -1))
            // {
            //     if($result->from_user_id==Auth()->User()->id)
            //     {
            //         $form_status='hide';
            //     }
            // }
            // $counter++;
        }
        return json_encode(['output' => $output, 'form_status' => $form_status,'permamentStatus'=>$permamentStatus]);

    }
    function manage_complain_response(Request $request)
    {
        if($post_data = $request->all())
        {
            $row = Complain_ticket::select('id','ticket_no','to_user_id','from_user_id','otp')->where(['id'=>$request->complain_ticket_id])->first();
            //////////  form validation //////////
            $validator = Validator::make($request->all(), [
                'remkars' => 'required',
                'status'  => 'required',
                'complain_ticket_id' => 'required',
                // 'response_image' => 'image|mimes:jpeg,jpg,png|max:2048',
            ]);
            ##########  update complain ticket status
            $complainOtp = mt_rand(000000,999999);
            $complainStatus = ($request->status==2) ? 'Temporary' : 'Permanent';
            $from_user_id = Auth()->User()->id;
            $to_user_id = $row->from_user_id;
            if($request->submit_btn=='close_complain')
            {
                $validator = Validator::make($request->all(), [
                    'otp' => 'required',
                ]);
                if($row->otp!=$request->otp)
                {
                    return redirect()->back()->with('error','OTP Not Matched Please Try Again');
                }
                else
                {
                    Complain_ticket::where(['id'=>$request->complain_ticket_id])->update(['status'=>4]);
                }
            }
            else
            {
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator);
                }
                ########## send sms to sender
                $fromuserDtl = get_user_by_id_with_selected_column($from_user_id);
                $fusername = $fromuserDtl->name;
                $fusermobile = $fromuserDtl->mobile;
                $touserDtl = get_user_by_id_with_selected_column($to_user_id);
                $tusername = $touserDtl->name;
                $tusermobile = $touserDtl->mobile;
                
                $sms = "Dear ".$tusername."Your complaint number ".$row->ticket_no.". Has been ".$complainStatus."resolved by".$fusername." and OTP is ".$complainOtp." UNIRMS";
                send_mobile_sms($tusermobile,$sms);
                $ctUp['otp'] = $complainOtp;
                $ctUp['status'] = $request->status;
                
                Complain_ticket::where(['id'=>$request->complain_ticket_id])->update($ctUp);
            }
            ########## if validation fails then show error message
            $request_file = $request->file('response_image');
            if($request->hasFile('response_image'))
            {
                $file_name_compain_image = mt_rand(00,99).time().$request_file->getClientOriginalName();
                $path = website_setting()->assets.'/complainResponse/';
                $width = '';
                $height = '';
                upload_image($request_file, $file_name_compain_image, $path,$width,$height);
            }
            else
            {
                $file_name_compain_image = '';
            }
            
            //////////  insert data //////////
            $db = new Complain_ticket_response;
            $db->uid = Str::uuid()->toString();
            $db->complain_ticket_id = $row->id;
            $db->response_status = 'respondent';
            $db->to_user_id = $to_user_id;
            $db->from_user_id = $from_user_id;
            $db->title = $request->title;
            $db->remkars = $request->remkars;
            $db->response_image = $file_name_compain_image;
            $db->status = $request->status;
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->time_stamps = time(); 
            $db->save();
            
            return redirect()->back()->with('success','Complain Response Added Successfully.');
        }
    }
}
