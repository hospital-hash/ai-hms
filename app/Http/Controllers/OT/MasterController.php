<?php

namespace App\Http\Controllers\OT;
use App\Http\Controllers\OT\OTMasterController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\OT\{
    Ot_master,
    Ot_service,
    Ot_equipment,
    Ot_charge_master,
    Ot_charge_master_cart,
    Ot_service_charge_session_cart,
    Ot_request_ot_booking, 
    Ot_request_ot_surgery_type,
    Ot_charge_post,
    Ot_charge_post_cart
       
};
use App\Models\Admin\TPA_Master;

use DB;

error_reporting(0);
class MasterController extends OTMasterController
{
    public $order_mode = 'IPD';
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
    }
    function ot_master(Request $request)
    {
        $page_data = get_current_page_data();
        $results = Ot_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(global_pagination());
        return view('ot/ot_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_ot_master(Request $request)
    {
        if($post_data = $request->post())
        {
            //////////  form validation //////////
            $request->validate([
                'name'  => 'required|string',
            ]);
            //////////  insert data //////////
            $db = new Ot_master;
            $db->name = $post_data['name'];
            $db->center_code = Auth()->User()->center_code;
            $db->created_by_id = Auth()->User()->id;
            $db->created_by_name = Auth()->User()->name;
            $db->save();
            return redirect()->back()->with('success','Data Added Successfully.');
        }
    }
    function update_ot_master(Request $request,$id,$timestamp)
    {
        $page_data = get_current_page_data();
        $results = Ot_master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(global_pagination());
        $page_data['result_row'] = Ot_master::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        if($post_data = $request->post())
        {
            if($page_data['result_row'])
            {
                $request->validate([
                    'name'  => 'required|string',
                ]);
                $dbUp['name'] = $post_data['name'];
                
                Ot_master::where('id',$id)->update($dbUp);
                return redirect('ot/master/ot-master')->with('success','Data Upate Successfully.');
            }
        }
        return view('ot/ot_master',['results'=>$results,'page_data'=>$page_data,'id'=>$id,'timestamp'=>$timestamp]);
    }
    function delete_op_master(Request $request,$id, $timestamp)
    {
        Ot_master::where(['id'=>$id,'timestamp'=>$timestamp])->update(['status'=>2]);
        $response = "success";
        $message = "OT Master Delete Successfully.";
        return redirect()->back()->with($response,$message);
    }
    function ot_charge_master(Request $request)
    {
        $page_data = get_current_page_data();
        $results = TPA_Master::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(global_pagination());
        return view('ot/ot_charge_master',['results'=>$results,'page_data'=>$page_data]);
    }
    function sub_ot_charge_master(Request $request,$company_id)
    {
        $page_data = get_current_page_data();
        $ot_service_session_id = $request->session()->get('ot_service_session_id');
        $page_data['session_service'] = Ot_service_charge_session_cart::where(['session_id'=>$ot_service_session_id])->get();
        $page_data['result_row'] = TPA_Master::where('id',$company_id)->first();
        return view('ot/sub_ot_charge_master',['page_data'=>$page_data,'company_id'=>$company_id]);
    }
    function get_service_charge_by_company_ward_service_head_service_code_id(Request $request)
    {
        $data = $request->all();
        $company = get_company_by_id($data['company_id']);
        if($company->dependent==true)
        {
            $company_id = $company->dependent;
        }
        else
        {
            $company_id = $company->id;
        }
        $result_row =  $this->get_soc_service_charge($company_id, $data['service_head_id'], $data['service_id'], $data['ward_id']);
        $otCharge = Ot_charge_master::where(['company_id'=>$company_id,'ward_id'=>$data['ward_id'],'service_head_id'=>$data['service_head_id'],'service_id'=>get_service_master($data['service_id'])->sm_code])->first();
        if($otCharge){
        $output = '
            <table class="table table-striped table-hover full-width"  id="ot_charge_master_row">
                <thead>
                    <tr class="theade_tr_style" style="font-size: 12px;">
                        <th nowrap> Company	 </th>
                        <th nowrap> Ward</th>
                        <th nowrap> Service Head</th>
                        <th nowrap> Service Master </th>
                        <th nowrap> Total Amount</th>
                        <th nowrap> Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>'.$otCharge->company_name.'</td>
                        <td>'.$otCharge->ward_name.'</td>
                        <td>'.$otCharge->service_head_name.'</td>
                        <td>'.$otCharge->service_name.'</td>
                        <td>'.$otCharge->total_amount.'</td>
                        <td>
                            <a href="javascript:void(0)" 
                            data-id="'.$otCharge->id.'" 
                            class="btn btn-danger btn-xs remove_ot_charge_master_item"
                            data-url="'.url('ot/master/remove-ot-charge-master-item').'">
                                <i class="fa fa-trash-o "></i>
                            </a>
                        </td>
                    </tr>
                </tbody>
                <thead>
                    <tr class="theade_tr_style" style="font-size: 12px;">
                        <th nowrap> Sr No	 </th>
                        <th nowrap> Billing Head</th>
                        <th nowrap> Charge Name</th>
                        <th nowrap> Type </th>
                        <th nowrap> Value</th>
                        <th nowrap> Amount</th>
                    </tr>
                </thead>
                <tbody>
        ';
        $wardCarts = DB::table('ot_charge_master_carts')->where(['charge_master_id'=>$otCharge->charge_master_id])->get();
        
        foreach($wardCarts as $wardCart){
        $output .= '
                    <tr>
                        <td>1</td>
                        <td>'.$wardCart->ot_service_head_name.'</td>
                        <td>'.$wardCart->ot_service_name.'</td>
                        <td>'.$wardCart->ot_service_charge_type.'</td>
                        <td>'.$wardCart->ot_service_charge_type_amount.'</td>
                        <td>'.round($wardCart->ot_service_charge_amount).'</td>
                    </tr>
        ';
        }
        $output .= '
                </tbody>
            </table>
        ';
        }
        $response = [
            'soc_charge'=>@$result_row->soc_charge.'.00',
            'output'=>$output
        ];
        return json_encode($response);





        // return @$result_row->soc_charge.'.00';
    }
    function store_ot_charge_in_session_cart(Request $request)
    {
        $data = $request->all();
        
        $request->validate([
            'company_id'  => 'required',
            'ward_id'  => 'required',
            'service_head_id'  => 'required',
            'service_id'  => 'required',
            'ot_service_head_code'  => 'required',
            'ot_service_code'  => 'required',
            'ot_service_charge_type'  => 'required',
            'ot_service_charge_type_amount'  => 'required',       
        ]);
        ##########  get soc service charge
        $company = get_company_by_id($data['company_id']);
        if($company->dependent==true)
        {
            $company_id = $company->dependent;
        }
        else
        {
            $company_id = $company->id;
        }
        $result_row = $this->get_soc_service_charge($company_id, $data['service_head_id'], $data['service_id'], $data['ward_id']);
        if($data['ot_service_charge_type_amount'] > 100)
        {
            echo "invalid value";
        }
        else
        {
            ##########  create session & check session
            if($request->session()->get('ot_service_session_id'))
            {
                $ot_service_session_id = $request->session()->get('ot_service_session_id');
            }
            else
            {
                $request->session()->put('ot_service_session_id', mt_rand(00000000,99999999));
                $ot_service_session_id = $request->session()->get('ot_service_session_id');
            }
            
            ##########  check ot service exist in Ot_service_charge_session_cart
            $ot_service = Ot_service_charge_session_cart::where(['ot_service_head_code'=>$data['ot_service_head_code'],'ot_service_code'=>$data['ot_service_code'],'session_id'=>$ot_service_session_id])->first();
            $soc_charge =  $result_row->soc_charge;
            if($ot_service)
            {
                echo 'Service already inserted';
            }
            else
            {
                if($data['ot_service_charge_type']=='percent')
                {
                    $service_charge_amt = ($soc_charge * $data['ot_service_charge_type_amount'])/100;
                }
                ##########  sum ot total percent
                $total_percent = Ot_service_charge_session_cart::
                select("ot_service_charge_type_amount","session_id", DB::raw('SUM(ot_service_charge_type_amount) as total_amt'))
                ->where(['session_id'=>$ot_service_session_id])
                ->get()->toArray();
                $total_service_percent =  $total_percent[0]['total_amt'] + $data['ot_service_charge_type_amount'];
                if($total_service_percent > 100)
                {
                    echo "Amount is completed";
                }
                else
                {
                    $ins = new Ot_service_charge_session_cart;
                    $ins->session_id = $ot_service_session_id;
                    $ins->company_id = $data['company_id'];
                    $ins->company_name = get_company_by_id($data['company_id'])->credit_compay;
                    $ins->ward_id = $data['ward_id'];
                    $ins->ward_name = get_ward_master_by_id($data['ward_id'])->name;
                    $ins->service_head_id = $data['service_head_id'];
                    $ins->service_master_code = get_service_master($data['service_id'])->sm_code;
                    $ins->service_master_name = get_service_master($data['service_id'])->service_name;
                    $ins->soc_service_charge = $soc_charge;
                    $ins->ot_service_head_code = $data['ot_service_head_code'];
                    $ins->ot_service_head_name = 'OT CHARGE';
                    $ins->ot_service_code = $data['ot_service_code'];
                    $ins->ot_service_name = get_ot_service_by_code($data['ot_service_code'])->service_name;
                    $ins->ot_service_charge_type = $data['ot_service_charge_type'];
                    $ins->ot_service_charge_type_amount = $data['ot_service_charge_type_amount'];
                    $ins->ot_service_charge_amount = $service_charge_amt;
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->save();
                    echo "Data Inserted Successfully";
                }
            }
        }
    }
    function remove_ot_charge_session_item(Request $request)
    {
        $data = $request->all();
        $ot_service_session_id = $request->session()->get('ot_service_session_id');
        $ot_service = Ot_service_charge_session_cart::where(['session_id'=>$ot_service_session_id,'id'=>$data['cartid']])->delete();
        echo "item remove successfully.";
    }
    function remove_ot_session_data_from_cart_by_session_id(Request $request)
    {
        $ot_service_session_id = $request->session()->get('ot_service_session_id');
        Ot_service_charge_session_cart::where(['session_id'=>$ot_service_session_id])->delete();
    }
    
    function store_sub_ot_charge_master(Request $request, $company_id)
    {
        if($data = $request->post())
        {
            
            $result_row = Ot_charge_master::where(['company_id'=>$data['company_id'],'ward_id'=>$data['ward_id'],'service_head_id'=>$data['service_head_id'],'service_id'=>get_service_master($data['service_master_id'])->sm_code])->first();
            if($result_row)
            {
                return redirect()->back()->with('error','this servicer already inserted.');
            }
            else
            {
                ##########  validation 
                $request->validate([
                    'company_id'  => 'required',
                    'effective_date'  => 'required',
                    'ward_id'  => 'required',
                    'service_head_id'  => 'required',
                    'service_master_id'  => 'required',
                ]);
                ##########  check session data is exist or not
                $ot_service_session_id = $request->session()->get('ot_service_session_id');
                $ot_service_session_cart = Ot_service_charge_session_cart::where(['session_id'=>$ot_service_session_id])->get();
                if($ot_service_session_cart)
                {
                    $company = get_company_by_id($data['company_id']);
                    if($company->dependent==true)
                    {
                        $company_id = $company->dependent;
                    }
                    else
                    {
                        $company_id = $company->id;
                    }
                    ##########  if session cart data exist then get soc service
                    $soc_service = $this->get_soc_service_charge($company_id, $data['service_head_id'], $data['service_master_id'], $data['ward_id']);
                    $total_amt = 0;
                    $total_percent = 0;
                    foreach($ot_service_session_cart as $cart)
                    {
                        $total_amt += $cart->ot_service_charge_amount;
                        $total_percent += $cart->ot_service_charge_type_amount;
                    }
                    if($total_percent == 100 && settype($soc_service->soc_charge,'integer')==settype($total_amt,"integer"))
                    {
                        $charge_master_id = time().mt_rand(00,99);
                        ##########  insert data in ot charge master cart table
                        foreach($ot_service_session_cart as $session_cart)
                        {
                            $ins = new Ot_charge_master_cart;
                            $ins->charge_master_id = $charge_master_id;
                            $ins->company_id = $company_id;
                            $ins->company_name = get_company_by_id($company_id)->credit_compay;
                            $ins->ward_id = $session_cart->ward_id;
                            $ins->ward_name = $session_cart->ward_name;
                            $ins->service_head_id = $session_cart->service_head_id;
                            $ins->service_head_name = get_service_head($session_cart->service_head_id)->name;
                            $ins->service_master_code = $session_cart->service_master_code;
                            $ins->service_master_name = $session_cart->service_master_name;
                            $ins->soc_service_charge = $soc_service->soc_charge;
                            $ins->ot_service_head_code = $session_cart->ot_service_head_code;
                            $ins->ot_service_head_name = 'OT CHARGE';
                            $ins->ot_service_code = $session_cart->ot_service_code;
                            $ins->ot_service_name = get_ot_service_by_code($session_cart->ot_service_code)->service_name;
                            $ins->ot_service_charge_type = $session_cart->ot_service_charge_type;
                            $ins->ot_service_charge_type_amount = $session_cart->ot_service_charge_type_amount;
                            $ins->ot_service_charge_amount = $session_cart->ot_service_charge_amount;
                            $ins->center_code = Auth()->User()->center_code;
                            $ins->created_by_id = Auth()->User()->id;
                            $ins->created_by_name = Auth()->User()->name;
                            $ins->save();
                        }
                        ##########  insert data in ot charge master table
                        $ins = new Ot_charge_master;
                        $ins->charge_master_id = $charge_master_id;
                        $ins->company_id = $company_id;
                        $ins->company_name = get_company_by_id($company_id)->credit_compay;
                        $ins->effective_date = $data['effective_date'];
                        $ins->ward_id = $data['ward_id'];
                        $ins->ward_name = get_ward_master_by_id($data['ward_id'])->name;
                        $ins->service_head_id = $data['service_head_id'];
                        $ins->service_head_name = get_service_head($data['service_head_id'])->name;
                        $ins->service_id = get_service_master($data['service_master_id'])->sm_code;
                        $ins->service_name = get_service_master($data['service_master_id'])->service_name;
                        $ins->emergency_charge = @$data['emergency_charge'];
                        $ins->total_amount = $soc_service->soc_charge;
                        $ins->center_code = Auth()->User()->center_code;
                        $ins->created_by_id = Auth()->User()->id;
                        $ins->created_by_name = Auth()->User()->name;
                        $ins->save();
                        ##########  remove session ot session && session cart data
                        Ot_service_charge_session_cart::where(['session_id'=>$ot_service_session_id])->delete();
                        return redirect()->back()->with('success','OT Service Added Successfully.');
                    }
                    else
                    {
                        return redirect()->back()->with('error','Invalid OT Services.');
                    }
                    
                }
            }
        }
    }
    function remove_ot_charge_master_item(Request $request)
    {
        $post_data = $request->all();
        $otCharge = DB::table('ot_charge_masters')->where('id',$post_data['cartid'])->first();
        if($otCharge)
        {
            DB::table('ot_charge_master_carts')->where(['charge_master_id'=>$otCharge->charge_master_id])->delete();
        }
        DB::table('ot_charge_masters')->where('id',$post_data['cartid'])->delete();
        echo "item Removed Successfully.";
    }
    function cancel_ot_booking(Request $request)
    {
        $page_data = get_current_page_data();
        $patientData = [];
        $results = [];
        $results['ot_charge_post'] = [];
        if($post_data = $request->all())
        {
            $page_data['patient'] = get_ipd_consultation_row_by_ipid($post_data['ipid']);
            if($post_data['SearchPatient']==true)
            {
                if($page_data['patient']==true)
                {
                    $patient_name = get_patient_by_patient_code($page_data['patient']->member_code)->first_name.' '.get_patient_by_patient_code($page_data['patient']->member_code)->middle_name.' '.get_patient_by_patient_code($page_data['patient']->member_code)->last_name;
                    $patientData = [
                        
                        'patientName' => $patient_name,
                        'uhid' => $page_data['patient']->member_code,
                        'admissionDate'=>$page_data['patient']->created_at,
                        'gurdianName'=>get_patient_by_patient_code($page_data['patient']->member_code)->guardian_name,
                        'age'=>get_patient_by_patient_code($page_data['patient']->member_code)->age,
                        'gender'=>get_gender_by_id(get_patient_by_patient_code($page_data['patient']->member_code)->gender_id)->name,
                        'discharge_date'=>$page_data['patient']->updated_at,
                        'ipd_wallet_balance'=>$page_data['patient']->ipd_wallet_balance,
                        'discharge_status'=>get_mrd_discharge_types_by_id($page_data['patient']->discharge_type_id)->name,
                    ];
                    $results['ot_charge_post'] = Ot_charge_post::where(['status'=>1,'ipid_opid'=>$post_data['ipid']])->get();
                    return view('ot/master/cancel_ot_booking',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData,'results'=>$results]);
                }
                else
                {
                    return redirect()->back()->with('error','Invalid Patient or Patient not Discharge Yet.');
                }
            }
            if($post_data['cancel_ot_booking']=="cancel")
            {
                $row = Ot_charge_post::where(['status'=>1,'id'=>$post_data['row_id'],'time_stamp'=>$post_data['row_time_stamp']])->first();
                if($row==true)
                {
                    $data['cancelled_by_id'] = Auth()->User()->id;
                    $data['cancelled_by_name'] = Auth()->User()->name;
                    $data['cancelled_time_stamp'] = time();
                    $data['status'] = 2;
                    $data['cancelled_no'] = get_today_order_id('OTCAN','ot_charge_posts');
                    // update ot booking post table
                    Ot_charge_post::where(['status'=>1,'id'=>$post_data['row_id'],'time_stamp'=>$post_data['row_time_stamp']])->update($data);
                    // update ot booking post cart table
                    Ot_charge_post_cart::where(['ot_post_id'=>$row->ot_post_id])->update(['status'=>3]);
                    return redirect('ot/master/cancel-ot-booking')->with('success','Booking Cancelled Successfully');
                }
                else
                {
                    return redirect('ot/master/cancel-ot-booking')->with('error','Invalid Booking ID');
                }        
            }
        }
        else
        {
            return view('ot/master/cancel_ot_booking',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData,'results'=>$results]);
        }
    }
}
