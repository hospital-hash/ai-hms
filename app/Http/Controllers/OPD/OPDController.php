<?php

namespace App\Http\Controllers\OPD;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OPD\Master_OPD_Controller;
use App\Http\Controllers\HospitalController;
use Illuminate\Http\Request;

use App\Models\Consultation;
use App\Models\Consultation_type;   
// use App\Models\OPD\OPD_Consultation;
// use App\Models\OPD\OPD_cart;
// use App\Models\OPD\OPD_Service_cart;
// use App\Models\OPD\OPD_Service;
use App\Models\OPD\{
    OPD_Consultation,
    OPD_cart,
    OPD_Service_cart,
    OPD_Service,
    OPD_Refund,
    OpdPackage,
    OpdPackageCart,
};
use App\Models\Mediclaim\{
    Mediclaim_payment_receive,
};
use App\Models\Member;
use App\Models\Patient;
use App\Models\User;
use App\Models\Member_detail;
use App\Models\Member_role;
use App\Models\Doctor_unit;
use App\Models\Referral_by_master;
use App\Models\OPD_Transaction;
use App\Models\Hospital_transaction;
use App\Models\Hospital_collection;
use App\Models\Hospital_counter_collection;
use App\Models\Hospital_counter_fund;
use App\Models\Hospital_collection_report;
use App\Models\Hospital_discount_approval;
use App\Models\Hospital\Hospital_token;
use App\Models\Admin\{
    Admin_discount_approval,
    Admin_Bill_Cancellation,
};
use Illuminate\Support\Facades\Crypt;

use DB;
use Illuminate\Support\Str;
use Dompdf\Dompdf;
use PDF;
use QRCode;
error_reporting(0);

class OPDController extends Master_OPD_Controller
{
    public $order_mode = 'OPD';
    public $parameters = '';
    public $qr_code_name = '';
    public $currentTimeStamp = '';
    public $current_from_date = '';
    public $current_to_date = '';
    function __construct()
    {
        $this->currentTimeStamp = time();
        $this->qr_code_name = time().mt_rand(00,99);
        $this->parameters = array('id'=>'','timestamp'=>'');
        $this->hospital_controller = new HospitalController;
        $this->current_from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $this->current_to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $this->uuid = Str::uuid()->toString();

    }
    function store_chief_complain(Request $request)
    {
        if($postData = $request->post())
        {
            DB::table('chief_complains')->insert(['name'=>strtoupper($postData['name'])]);
            return redirect()->back()->with('success','Chief Complain Added Successfully.');
        }
    }
    function opd_consultation(Request $request, $id='',$uhid='')
    {
        $page_data = array("page_title" => "OPD Consultation", "page_url" => "opd/opd-consultation",'store_url'=>'opd/store-opd-consultation');
        $page_data['consults'] = [];
        if($uhid)
        {
            $dycryptUhid = Crypt::decryptString($uhid);
            $page_data['patient'] = Patient::select('patient_code','first_name','middle_name','last_name','email','mobile','gender_id','age','local_address','area','pin_code','id_number')->where(['patient_code'=>$dycryptUhid,'id'=>$id])->first();
            $page_data['consults'] = OPD_Consultation::select('member_code','op_id')->where("member_code","like","%".$dycryptUhid."%")->get();
            if($page_data['patient']==true)
            {
                return view('opd/opd_consultation',['results'=>$results,'page_data'=>$page_data]);
            }
            else
            {
                return redirect()->back()->with('error','Invalid UHID');
            }
        }
        else
        {
            // get_hospital_receipt_last_insert_row(); die();
            return view('opd/opd_consultation',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function get_patient_info(Request $request)
    {
        $response = array();
        $member_code = $request->get('member_code');
        $result = DB::table('patients')->where(['patient_code'=>$member_code,'patient_role'=>1,'status'=>1])->first();
        $data = [
            'gender' => get_gender_by_id($result->gender_id)->name,
            'new_area' => get_post_with_pin_by_id($result->area)->PostOfficeName,
            'company_name' => get_company_by_id($result->scheme_id)->credit_compay,
            'marital_status' => get_maritals_by_id($result->marital_id)->name,
            'country_name' => get_country_by_id($result->country_id)->name,
            'state_name' => get_state_by_id($result->state_id)->name,
            'city_name' => get_city_by_id($result->city_id)->name,
            'id_card_no'=>$result->id_number,
        ];
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$result,
                'other_data' => $data,
                'msg'=>'Valid Patient'
            ];
        }
        else
        {
            $response = [
                'status'=>404,
                'data'=>'',
                'msg'=>'Invalid Valid Patient'
            ];
        }
        return json_encode($response);
    }
    function get_patient_list_with_code(Request $request)
    {
        $service_session_id = $request->session()->get('service_session_id');
        OPD_cart::where(['service_session_id'=>$service_session_id])->delete();
        $member_code = $request->get('member_code');
        $output = '';
        $results = DB::table('patients')->select('id','title','first_name','middle_name','last_name','patient_code','age','gender_id','guardian_name','local_address','mobile')->where("patient_code","like","%".$member_code."%")->whereIn('status',[0,1])->limit(10)->get();
        $idcode = 'WPID';
        $table_name = 'opd_consultations';
        $output .= '<ul style="list-style: none;">';
        foreach($results as $result)
        {
            $output .= '<li style="border: 1px solid #e1d6d6; margin: 1px 1px 1px 1px;"><a href="javascript:void(0)" class="get_patient_info add_btn" data-wp_id="'.get_patient_current_opid($idcode, $table_name).'" data-member_company="'.@$result->scheme_id.'" data-member_code="'.$result->patient_code.'" >'.$result->patient_code.'</a></li>';
        }
        $output .= '</ul>';

        echo $output;
    }
    function get_doctor_by_department(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = Member::select('id','first_name','middle_name','last_name','member_code')->where(['department_id'=>$data['department_id'],'member_role'=>1,'status'=>1])->get();
        if($results)
        {
            $output .= '<option value="">~~ Select Doctor ~~</option>';
            foreach($results as $result)
            {
                $doc_name = $result->first_name.' '.$result->middle_name.' '.$result->last_name;
                $output .= '<option value="'.$result->member_code.'">'.$doc_name.'</option>';
            }
            echo $output;
        } 
    }
    function get_doctor_unit_by_doctor_id(Request $request)
    {
        $output = '';
        $data = $request->all();
       
        $doctor = Member::select('id','first_name','middle_name','last_name','unit')->where(['member_code'=>$data['member_code'],'member_role'=>1])->first();
        $results = Doctor_unit::where('id',$doctor->unit)->get();
        if($results)
        {
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->unit_name.'</option>';
            }
        } 
        echo $output;
    }
    function get_referral_master_by_referral_type_id(Request $request)
    {
        $output = '';
        $data = $request->all();
        if($data['referral_type_id']==7)
        {
            $results = Member::select('id','first_name','middle_name','last_name','member_code')->where(['department_id'=>$data['department_id'],'member_role'=>1,'status'=>1])->get();
            if($results)
            {
                $output .= '<option value="">~~ Select Referred By ~~</option>';
                foreach($results as $result)
                {
                    $output .= '<option value="'.$result->member_code.'">Dr. '.ucfirst($result->first_name .' '.$result->middle_name.' '.$result->last_name).'</option>';
                }
            } 
        }
        else
        {
            $results = Referral_by_master::select('id','name','member_code')->where(['referral_type_id'=>$data['referral_type_id'],'status'=>1])->get();
            if($results)
            {
                $output .= '<option value="">~~ Select Referred By ~~</option>';
                foreach($results as $result)
                {
                    $output .= '<option value="'.$result->member_code.'">'.ucfirst($result->name).'</option>';
                }
            } 
        }
        
        echo $output;
    }
    function get_referral_master_by_referral_type_id_for_search(Request $request)
    {
        $output = '';
        $data = $request->all();
        if($data['referral_type_id']==7)
        {
            $results = Member::select('id','first_name','middle_name','last_name','member_code')->where(['member_role'=>1,'status'=>1])->where("first_name","like","%".$request->referral_master_name."%")->get();
            // if($results)
            // {
            //     $output .= '<option value="">~~ Select Referred By ~~</option>';
            //     foreach($results as $result)
            //     {
            //         $output .= '<option value="'.$result->member_code.'">Dr. '.ucfirst($result->first_name .' '.$result->middle_name.' '.$result->last_name).'</option>';
            //     }
            // } 
            $output .= '
            <div style="height:300px; overflow: scroll; top: 0;">';
            foreach($results as $result)
            {
            $output .= '
                    <div class="search_suggestion" style="margin:10px;">
                        <a href="javascript:void(0)" id="referred_by_master" class="referred_by_master" 
                        data-referred_by_master_name="'.ucfirst($result->first_name .' '.$result->middle_name.' '.$result->last_name).'" 
                        data-referred_by_master_id="'.$result->member_code.'"
                    > '.ucfirst($result->first_name .' '.$result->middle_name.' '.$result->last_name).'</a>
                    </div>';
            }
            $output .= '</div>';
        }
        else
        {
            $results = Referral_by_master::select('id','name','member_code')->where(['referral_type_id'=>$data['referral_type_id'],'status'=>1])->where("name","like","%".$request->referral_master_name."%")->get();
            
            $output .= '
            <div style="height:300px; overflow: scroll; top: 0;">';
            foreach($results as $result)
            {
            $output .= '
                    <div class="search_suggestion" style="margin:10px;">
                        <a href="javascript:void(0)" id="referred_by_master" class="referred_by_master" 
                        data-referred_by_master_name="'.ucfirst($result->name).'" 
                        data-referred_by_master_id="'.$result->member_code.'"
                    > '.$result->name.'</a>
                    </div>';
            }
            $output .= '</div>';
            
        }
        echo $output;
    }
    function get_doctor_charge_by_company_doctor_consultation_id(Request $request)
    {
        $response = array();
        $data = $request->all();
        $company = get_company_by_id($data['company_id']);
        if($company->dependent=='dependent')
        {
            $company_id = 2;
        }
        else
        {
            $company_id = $data['company_id'];
        }
        $result = DB::table('doctor_charge_masters')->where(['company_id'=>$company_id,'member_code'=>$data['member_code'],'doc_consultations_id'=>$data['consultation_id']])->first();
        if(@$result->discount_type==null)
        {
            
        }
        if(@$result->discount_type=='percent')
        {
            $discount = ($result->consultation_fee*@$result->discount_amt)/100;
            $payable_amt = @$result->consultation_fee - $discount;
        }
        else
        {
            $payable_amt = @$result->consultation_fee - @$result->discount_amt;
        }
        $consult_fee = @$result->consultation_fee==null ? 'Null' : @$result->consultation_fee;
        $dis_amt = @$result->discount_amt==null ? 'Null' : @$result->discount_amt; 
        $dis_type = @$result->discount_type==null ? 'Null' : @$result->discount_type;
        if($result)
        {
            $response = [
                'status'=>200,
                'consultation_fee' =>@$consult_fee,
                'fee_discount'=> @$dis_amt,
                'discount_type' => @$dis_type,
                'payable_amt' => @$payable_amt,
                'msg'=>'Valid data',
            ];
        }
        else
        {
            $response = [
                'status'=>404,
                'data'=>'',
                'msg'=>'Invalid Valid data'
            ];
        }
        return json_encode($response);
    }
    function store_opd_consultation(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'appt_number'  => 'required',
                'member_code'  => 'required',
                'opid'  => 'required',
                'company_id'  => 'required',
                'department_id'  => 'required',
                'doctor_code'  => 'required',
                'consultation_id'  => 'required',
                'paid_amount'  => 'integer|required',
                'payment_mode'  => 'required',
                'first_document' => 'mimes:png,jpg,jpeg,pdf|max:2048',
                'second_document' => 'mimes:png,jpg,jpeg,pdf|max:2048'
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                $opid = get_patient_current_opid('OPID', 'opd_consultations');
                $opd_qry = OPD_Consultation::where(['op_id'=>$opid])->first();
                $patient = Patient::where('patient_code',$post_data['member_code'])->first();
                
                $years = ($patient->years) ? substr($patient->years,0,3) : 0; 
                $months = ($patient->months) ? substr($patient->months,0,3) : 0; 
                $days = ($patient->days) ? substr($patient->days,0,3) : 0;
                
                $patientDob = ($patient->dob) ? $patient->dob : getDateOfBirthByYYMMDD($years,$months,$days);  
               
                $ageCalculator = calculateAge($patientDob); 
                $patientCurrentAge = $ageCalculator['years']. ' '. $ageCalculator['months']. ' '. $ageCalculator['days'];
                // die();
                if($patient->patient_type!=Auth()->User()->user_type)
                {
                    return redirect()->back()->with('error','This Patient is '.$patient->patient_type.', You are not allowed Book Consultation.');
                }
                if($opd_qry == true)
                {
                    return $response = [
                        'status' => 201,
                        'msg'=> 'Invalid OPID',
                    ];
                    // return redirect()->back()->with('error','Invalid OPID');
                }
                else
                {
                    if($patient == false)
                    {
                        return $response = [
                            'status' => 201,
                            'msg'=> 'Invalid Patient or UHID',
                        ];
                    }
                    else
                    {
                        ##########   get doctor charges
                        $doc_charge_qry = DB::table('doctor_charge_masters')->where(['company_id'=>$post_data['company_id'],'member_code'=>$post_data['doctor_code'],'doc_consultations_id'=>$post_data['consultation_id']])->first();
                        @$doc_charge_qry->consultation_fee;
                        if(false)
                        // if(@$doc_charge_qry->consultation_fee < $post_data['paid_amount'])
                        {
                            return $response = [
                                'status' => 203,
                                'msg'=> 'Paid Amount is Not valid.',
                            ];
                        }
                        else
                        {
                            
                            $company = get_company_by_id($post_data['company_id']);
                            if($company->opd_consultation=='true' && $doc_charge_qry->consultation_fee==$post_data['paid_amount'])
                            {
                                // if($patient->patient_type=='external')
                                // {
                                //     $post_data['paid_amount'] = 0;
                                // }
                                // if($patient->patient_type=='internal')
                                // {
                                //     $post_data['paid_amount'] = $post_data['paid_amount'];
                                // }
                                ##########  if doctor discount type percent
                                if(@$doc_charge_qry->discount_type=='percent')
                                {
                                    @$discount = (@$doc_charge_qry->consultation_fee*$doc_charge_qry->discount_amt)/100;
                                    @$payable_amt = @$doc_charge_qry->consultation_fee - @$discount;
                                }
                                else
                                {
                                    @$payable_amt = @$doc_charge_qry->consultation_fee - @$doc_charge_qry->discount_amt;
                                }
                                ########## check patient type patient is external or internal
                                $paid_amount = 0; $pending_amount = 0; $discount_amount = 0;
                                if($patient->patient_type=='internal')
                                {
                                    $paid_amount = $post_data['paid_amount'];
                                    $pending_amount = @$payable_amt - $post_data['paid_amount'];
                                    $discount_amount = 0;
                                    $post_data['paid_amount'] = $post_data['paid_amount'];
                                }
                                if($patient->patient_type=='external')
                                {
                                    $paid_amount = 0;
                                    $pending_amount = 0;
                                    $discount_amount = $payable_amt;
                                    $post_data['paid_amount'] = 0;
                                }
                                if($post_data['paid_amount']!='' || $post_data['paid_amount']==0)
                                {
                                    
                                    // genrate qr code for opd consultation
                                    $qr_code_name = time().mt_rand(00,99);
                                    $qrcode=$qr_code_name.'.png';
                                    $path = website_setting()->assets.'/qr_code/opd_consultation/'.$qr_code_name.'.png';
                                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                                    $first_document = $request->file('first_document');
                                    if($request->hasFile('first_document'))
                                    {
                                        $documentPath = website_setting()->assets.'/opd/opdConsultation';
                                        $first_document_name = @time().$first_document->getClientOriginalName();
                                        @$first_document->move($documentPath,$first_document_name);
                                    }
                                    else
                                    {
                                        $first_document_name = '';
                                    }
                                    $second_document = $request->file('second_document');
                                    if($request->hasFile('second_document'))
                                    {
                                        $documentPath = website_setting()->assets.'/opd/opdConsultation';
                                        $second_document_name = @time().$second_document->getClientOriginalName();
                                        @$second_document->move($documentPath,$second_document_name);
                                    }
                                    else
                                    {
                                        $second_document_name = '';
                                    }
                                    ########## if opd consultation paid amount is less then 0 then make receipt no
                                    if($post_data['paid_amount']>0)
                                    {
                                        $hospital_receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                                    }
                                    else
                                    {
                                        $hospital_receipt_no = get_patient_current_opid('/OPD/RECE', 'opd_consultations');
                                    }
                                    // insert data for opd consultation
                                    $db = new OPD_Consultation;
                                    $op_id = $opid;
                                    $hospital_bill_no = global_hospital_bill_no(); 
                                    $appointment_number = get_patient_current_opid('/OPD/CONST', 'opd_consultations');
                                    $db->bill_no = $hospital_bill_no;//$post_data['bill_no'];
                                    $db->receipt_no = $hospital_receipt_no;//$post_data['receipt_no'];
                                    $db->appointment_number = $appointment_number;
                                    $db->member_code = $post_data['member_code'];
                                    $db->op_id = $op_id;
                                    $db->qr_code = $qrcode;
                                    $db->first_name = strtoupper($post_data['first_name']);
                                    $db->middle_name = strtoupper($post_data['middle_name']);
                                    $db->last_name = strtoupper($post_data['last_name']);
                                    $db->email = $post_data['email'];
                                    $db->mobile = $post_data['mobile'];
                                    $db->gender = $post_data['gender'];
                                    $db->age = $patientCurrentAge;//$post_data['age'];
                                    $db->local_address = $post_data['local_address'];
                                    $db->area = $post_data['area'];
                                    $db->pin_code = $post_data['pin_code'];
                                    $db->company_id = $post_data['company_id'];
                                    $db->ref_letter_no = $post_data['ref_letter_no'];
                                    $db->id_card_no = $post_data['id_card_no'];
                                    $db->department_id = $post_data['department_id'];
                                    $db->doctor_id = $post_data['doctor_code'];
                                    $db->doctor_unit_id = @$post_data['doctor_unit_id'];
                                    $db->consultation_id = $post_data['consultation_id'];
                                    $db->consultation_fee = round(@$doc_charge_qry->consultation_fee);
                                    $db->fee_discount = round(@$doc_charge_qry->discount_amt).' '.@$doc_charge_qry->discount_type;
                                    $db->payable_amt = round(@$payable_amt);
                                    $db->paid_amount = round($paid_amount);
                                    $db->pending_amount = round($pending_amount);
                                    $db->discount_amount = round($discount_amount);
                                    $db->referred_type_id = $post_data['referral_type_id'];
                                    $db->referred_by_id = $post_data['referred_by_master_id'];
                                    $db->remark = @$post_data['remarks'];
                                    $db->chief_complain_id = @$post_data['chief_complain_id'];
                                    $db->mlc = '';
                                    $db->religion = '';
                                    $db->payment_mode = $post_data['payment_mode'];
                                    $db->bank_id = $post_data['bank_id'];
                                    $db->cheque_date = $post_data['cheque_date'];
                                    $db->check_number = $post_data['check_number'];
                                    $db->online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                                    $db->online_card_number = $post_data['online_card_number'];
                                    $db->online_bank_id = $post_data['online_bank_id'];
                                    $db->online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                                    $db->upi_number = $post_data['upi_number'];
                                    $db->consultation_type = $patient->patient_type;
                                    $db->opd_wallet_balance = 0;
                                    $db->first_document_name = $post_data['first_document_name'];
                                    $db->first_document = $first_document_name;
                                    $db->second_document_name = $post_data['second_document_name'];
                                    $db->second_document = $second_document_name;
                                    $db->center_code = Auth()->User()->center_code;
                                    $db->created_by_id = Auth()->User()->id;
                                    $db->created_by_name = Auth()->User()->name;
                                    $db->timestamp = time();
                                    $db->save();
                                    $last_ins_id = DB::getPDO()->lastInsertId();
                                    $other_url = 'opd_consultation_print/'.$last_ins_id;
                                    if($patient->patient_type=='internal')
                                    {
                                        ##########  insert data into hospital token genration
                                        $insToken = new Hospital_token;
                                        $insToken->uid = Str::uuid()->toString();
                                        $insToken->token_no = get_today_order_id('TOKEN/NO', 'hospital_tokens');
                                        $insToken->token_for = 'OpdConsultation';
                                        $insToken->token_for_receipt_no = $hospital_bill_no;
                                        $insToken->uhid = $post_data['member_code'];
                                        $insToken->ipid_opid = $op_id;
                                        $insToken->patient_type = $patient->patient_type;
                                        $insToken->assign_no = 0;
                                        $insToken->center_code = Auth()->User()->center_code;
                                        $insToken->created_by_id = Auth()->User()->id;
                                        $insToken->created_by_name = Auth()->User()->name;
                                        $insToken->status = 0;
                                        $insToken->time_stamps = time();
                                        $insToken->save();
                                    }
                                    ########## if opd consultation paid amount is less then 0 then make receipt no
                                    if($post_data['paid_amount']>0)
                                    {
                                        update_hospital_receipt_no();
                                    }
                                    ########## update hospital receipt no & bill no
                                    update_hospital_bill_no();
                                    ##########  insert data in hospital transactions ##########
                                    ##########  insert data in hospital service transaction
                                    $data['patient_mode'] = $this->order_mode;
                                    $data['transaction_for'] = 'OPD Consultation';
                                    $data['transaction_for_type'] ='';
                                    $data['transaction_for_id'] = $last_ins_id;
                                    $data['transaction_for_no'] = $appointment_number;
                                    $data['uhid_wpid'] = $post_data['member_code'];
                                    $data['ipid_opid'] = $op_id;
                                    $data['title_id'] = $patient->title;
                                    $data['title_name'] = $patient->title;
                                    $data['first_name'] = $patient->first_name;
                                    $data['middle_name'] = $patient->middle_name;
                                    $data['last_name'] = $patient->last_name;
                                    $data['dob'] = $patient->dob;
                                    $data['days'] = $patient->days;
                                    $data['month'] = $patient->months;
                                    $data['year'] = $patient->years;
                                    $data['age'] = $patient->age;
                                    $data['email_id'] = $patient->email;
                                    $data['gender_id'] = $patient->gender_id;
                                    $data['gender_name'] = get_gender_by_id($patient->gender_id)->name;
                                    $data['marital_id'] = $patient->marital_id;
                                    $data['marital_name'] = get_maritals_by_id($patient->marital_id)->name;
                                    $data['occupation'] = $patient->occupation;
                                    $data['mobile_no'] = $patient->mobile;
                                    $data['company_id'] = $post_data['company_id'];
                                    $data['company_name'] = get_company_by_id($post_data['company_id'])->credit_compay;
                                    $data['department_id'] = $post_data['department_id'];
                                    $data['department_name'] = get_hospital_sub_department_by_id($post_data['department_id'])->name;
                                    $data['doctor_code'] = $post_data['doctor_code'];
                                    $data['doctor_name'] = get_member_by_code($post_data['doctor_code'])->fist_name.' '.get_member_by_code($post_data['doctor_code'])->middle.' '.get_member_by_code($post_data['doctor_code'])->last_name;
                                    $data['doctor_unit_id'] = $post_data['doctor_unit_id'];
                                    $data['doctor_unit_name'] = get_doctor_unit_by_id($post_data['doctor_unit_id'])->unit_name;
                                    $data['ward_id'] = 14;
                                    $data['ward_name'] = 'OPD';
                                    $data['consultation_type_id'] = $post_data['consultation_id'];
                                    $data['consultation_type_name'] = get_consultation_type($post_data['consultation_id'])->name;
                                    $data['consultation_fee'] = @$doc_charge_qry->consultation_fee;
                                    $data['chief_complain_id_or_provisnal_diagnostic_id'] = $post_data['chief_complain_id'];
                                    $data['chief_complain_id_or_provisnal_diagnostic_name'] = get_chief_complain_by_id($post_data['chief_complain_id'])->name;
                                    $data['remkars'] = ucfirst(@$post_data['remarks']);
                                    $data['guardian_for_id'] = $patient->guardian_of;
                                    $data['guardian_for_name'] = $patient->guardian_of;
                                    $data['guardian_name'] = $patient->guardian_name;
                                    $data['blood_group_id'] = $patient->blood_group_id;
                                    $data['blood_group_name'] = get_blood_group_id($patient->blood_group_id)->name;
                                    $data['religion_id'] = $patient->religion_id;
                                    $data['religion_name'] = get_religions_by_id($patient->religion_id)->name;
                                    $data['address'] = $patient->local_address;
                                    $data['country_id'] = $patient->country_id;
                                    $data['country_name'] = get_country_by_id($patient->country_id)->name;
                                    $data['state_id'] = $patient->state_id;
                                    $data['state_name'] = get_state_by_id($patient->state_id)->name;
                                    $data['city_id'] = $patient->city_id;
                                    $data['city_name'] = get_city_by_id(@$patient->city_id)->name;
                                    $data['area_id'] = $patient->area;
                                    $data['area_name'] = get_area_with_pin_code_by_id($patient->area)->area_name;
                                    $data['pin_code'] = $patient->pin_code;
                                    $data['pan_no'] = $patient->pan_no;
                                    $data['id_type_id'] = $patient->id_type;
                                    $data['id_type_name'] = get_id_type_by_id($patient->id_type)->name;
                                    $data['id_type_no'] = $patient->id_number;
                                    $data['patient_type'] =$patient->patient_type;
                                    $this->hospital_controller->store_data_in_hospital_service_transactions($data);
                                    ########## variable for hospital transactions
                                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                                    $uhid = $post_data['member_code'];
                                    $order_receipt_no = $hospital_receipt_no;//$post_data['receipt_no'];
                                    $department_id = $post_data['department_id'];
                                    $order_mode = 'OPD';
                                    $order_type = 'OPD Consultation';
                                    $transacton_type = 'credit';
                                    $credit = round($paid_amount);
                                    $debit = 0;
                                    $balance = round($user_hosp_wallet + $paid_amount);
                                    $payment_mode = $post_data['payment_mode'];
                                    $bank_id = $post_data['bank_id'];
                                    $cheque_date = $post_data['cheque_date'];
                                    $check_number = $post_data['check_number'];
                                    $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                                    $online_card_number = $post_data['online_card_number'];
                                    $online_bank_id = $post_data['online_bank_id'];
                                    $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                                    $remarks = 'OPD Consultation Book Successfuly.';
        
                                    $hospital_controller = new HospitalController;
                                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$op_id,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                                    ##########  credit data in opd transactions ##########
                                    ########## variable for credit opd transactions
                                    if($paid_amount==@$payable_amt)
                                    {
                                        $transaction_type = 'credit';
                                        $transaction_id = 'TXN'.time().Auth()->User()->id;
                                        $reason = 'Credit By Hospital';
                                        $credit_amount = round($paid_amount);
                                        $debit_amount = 0;
                                        $remarks = 'Add Amount for consultation by hospital.';
                                        HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                                        $opd_const_fee = $paid_amount; 
                                    }
                                    else
                                    {
                                        $opd_const_fee = ($patient->patient_type=='internal') ? (@$payable_amt - $paid_amount) :  $paid_amount; 
                                    }
                                    ##########  debit data in opd transactions ##########
                                    ########## variable for debit opd transactions
                                    $transaction_type = 'debit';
                                    $reason = 'Consultation fee';
                                    $credit_amount = 0;
                                    $debit_amount = round($opd_const_fee);
                                    $remarks = @$post_data['remarks'];
                                    HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                                    ########## update user hospital wallet
                                    // $hospital_controller->user_hospital_wallet($balance);
                                    // $new_transaction_type = 'credit';
                                    $hospital_controller->user_hospital_balance($payment_mode, $new_transaction_type="credit", round($paid_amount));
                                    
                                    ##########  send sms 
                                    $mobile = $post_data['mobile'];
                                    $msg = "Dear  ".$post_data['first_name']." Your OPD Consultaton Booked successfully. UNITED";
                                    send_mobile_sms($mobile,urlencode($msg));
                                    return $response = [
                                        'status' => 200,
                                        'msg'=> 'OPD Consultation Book Successfully.',
                                        'id'=>$last_ins_id,
                                        'other_url'=>$other_url
                                    ];
                                }
                                else
                                {
                                    return $response = [
                                        'status' => 202,
                                        'msg'=> 'Invalid Amount',
                                    ];
                                }
                            }
                            else if($company->opd_consultation=='false')
                            {
                                if(@$doc_charge_qry->discount_type=='percent')
                                {
                                    @$discount = (@$doc_charge_qry->consultation_fee*$doc_charge_qry->discount_amt)/100;
                                    @$payable_amt = @$doc_charge_qry->consultation_fee - @$discount;
                                }
                                else
                                {
                                    @$payable_amt = @$doc_charge_qry->consultation_fee - @$doc_charge_qry->discount_amt;
                                }
                                ########## check patient type patient is external or internal
                                $paid_amount = 0; $pending_amount = 0; $discount_amount = 0;
                                if($patient->patient_type=='internal')
                                {
                                    $paid_amount = $post_data['paid_amount'];
                                    $pending_amount = @$payable_amt - $post_data['paid_amount'];
                                    $discount_amount = 0;
                                    $post_data['paid_amount'] = $post_data['paid_amount'];
                                }
                                if($patient->patient_type=='external')
                                {
                                    $paid_amount = 0;
                                    $pending_amount = 0;
                                    $discount_amount = $payable_amt;
                                    $post_data['paid_amount'] = 0;
                                }
                                if($post_data['paid_amount']!='' || $post_data['paid_amount']==0)
                                {
                                    // genrate qr code for opd consultation
                                    $qr_code_name = time().mt_rand(00,99);
                                    $qrcode=$qr_code_name.'.png';
                                    $path = website_setting()->assets.'/qr_code/opd_consultation/'.$qr_code_name.'.png';
                                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                                    $first_document = $request->file('first_document');
                                    if($request->hasFile('first_document'))
                                    {
                                        $documentPath = website_setting()->assets.'/opd/opdConsultation';
                                        $first_document_name = @time().$first_document->getClientOriginalName();
                                        @$first_document->move($documentPath,$first_document_name);
                                    }
                                    else
                                    {
                                        $first_document_name = '';
                                    }
                                    $second_document = $request->file('second_document');
                                    if($request->hasFile('second_document'))
                                    {
                                        $documentPath = website_setting()->assets.'/opd/opdConsultation';
                                        $second_document_name = @time().$second_document->getClientOriginalName();
                                        @$second_document->move($documentPath,$second_document_name);
                                    }
                                    else
                                    {
                                        $second_document_name = '';
                                    }
                                    ########## if opd consultation paid amount is less then 0 then make receipt no
                                    if($post_data['paid_amount']>0)
                                    {
                                        $hospital_receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                                    }
                                    else
                                    {
                                        $hospital_receipt_no = get_patient_current_opid('/OPD/RECE', 'opd_consultations');
                                    }
                                    // insert data for opd consultation
                                    $db = new OPD_Consultation;
                                    $op_id = $opid;
                                    $hospital_bill_no = global_hospital_bill_no();
                                    $appointment_number = get_patient_current_opid('/OPD/CONST', 'opd_consultations');
                                    $db->bill_no = $hospital_bill_no;//$post_data['bill_no'];
                                    $db->receipt_no = $hospital_receipt_no;//$post_data['receipt_no'];
                                    $db->appointment_number = $appointment_number;
                                    $db->member_code = $post_data['member_code'];
                                    $db->op_id = $op_id;
                                    $db->qr_code = $qrcode;
                                    $db->first_name = strtoupper($post_data['first_name']);
                                    $db->middle_name = strtoupper($post_data['middle_name']);
                                    $db->last_name = strtoupper($post_data['last_name']);
                                    $db->email = $post_data['email'];
                                    $db->mobile = $post_data['mobile'];
                                    $db->gender = $post_data['gender'];
                                    $db->age = $patientCurrentAge;//$post_data['age'];
                                    $db->local_address = $post_data['local_address'];
                                    $db->area = $post_data['area'];
                                    $db->pin_code = $post_data['pin_code'];
                                    $db->company_id = $post_data['company_id'];
                                    $db->ref_letter_no = $post_data['ref_letter_no'];
                                    $db->id_card_no = $post_data['id_card_no'];
                                    $db->department_id = $post_data['department_id'];
                                    $db->doctor_id = $post_data['doctor_code'];
                                    $db->doctor_unit_id = @$post_data['doctor_unit_id'];
                                    $db->consultation_id = $post_data['consultation_id'];
                                    $db->consultation_fee = round(@$doc_charge_qry->consultation_fee);
                                    $db->fee_discount = round(@$doc_charge_qry->discount_amt).' '.@$doc_charge_qry->discount_type;
                                    $db->payable_amt = round(@$payable_amt);
                                    $db->paid_amount = round($paid_amount);
                                    $db->pending_amount = round($pending_amount);
                                    $db->discount_amount = round($discount_amount);
                                    $db->referred_type_id = $post_data['referral_type_id'];
                                    $db->referred_by_id = $post_data['referred_by_master_id'];
                                    $db->remark = @$post_data['remarks'];
                                    $db->chief_complain_id = @$post_data['chief_complain_id'];
                                    $db->mlc = '';
                                    $db->religion = '';
                                    $db->payment_mode = $post_data['payment_mode'];
                                    $db->bank_id = $post_data['bank_id'];
                                    $db->cheque_date = $post_data['cheque_date'];
                                    $db->check_number = $post_data['check_number'];
                                    $db->online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                                    $db->online_card_number = $post_data['online_card_number'];
                                    $db->online_bank_id = $post_data['online_bank_id'];
                                    $db->online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                                    $db->upi_number = $post_data['upi_number'];
                                    $db->consultation_type = $patient->patient_type;
                                    $db->opd_wallet_balance = 0;
                                    $db->first_document_name = $post_data['first_document_name'];
                                    $db->first_document = $first_document_name;
                                    $db->second_document_name = $post_data['second_document_name'];
                                    $db->second_document = $second_document_name;
                                    $db->center_code = Auth()->User()->center_code;
                                    $db->created_by_id = Auth()->User()->id;
                                    $db->created_by_name = Auth()->User()->name;
                                    $db->timestamp = time();
                                    $db->save();
                                    $last_ins_id = DB::getPDO()->lastInsertId();
                                    $other_url = 'opd_consultation_print/'.$last_ins_id;
                                    ##########  insert data into hospital token genration
                                    if($patient->patient_type=='internal')
                                    {
                                        $insToken = new Hospital_token;
                                        $insToken->uid = Str::uuid()->toString();
                                        $insToken->token_no = get_today_order_id('TOKEN/NO', 'hospital_tokens');
                                        $insToken->token_for = 'OpdConsultation';
                                        $insToken->token_for_receipt_no = $hospital_bill_no;
                                        $insToken->uhid = $post_data['member_code'];
                                        $insToken->ipid_opid = $op_id;
                                        $insToken->patient_type = $patient->patient_type;
                                        $insToken->assign_no = 0;
                                        $insToken->center_code = Auth()->User()->center_code;
                                        $insToken->created_by_id = Auth()->User()->id;
                                        $insToken->created_by_name = Auth()->User()->name;
                                        $insToken->status = 0;
                                        $insToken->time_stamps = time();
                                        $insToken->save();
                                    }
                                    ########## if opd consultation paid amount is less then 0 then make receipt no
                                    if($post_data['paid_amount']>0)
                                    {
                                        update_hospital_receipt_no();
                                    }
                                    ########## update hospital receipt no & bill no
                                    update_hospital_bill_no();
                                    ##########  insert data in hospital transactions ##########
                                    ##########  insert data in hospital service transaction
                                    $data['patient_mode'] = $this->order_mode;
                                    $data['transaction_for'] = 'OPD Consultation';
                                    $data['transaction_for_type'] ='';
                                    $data['transaction_for_id'] = $last_ins_id;
                                    $data['transaction_for_no'] = $appointment_number;
                                    $data['uhid_wpid'] = $post_data['member_code'];
                                    $data['ipid_opid'] = $op_id;
                                    $data['title_id'] = $patient->title;
                                    $data['title_name'] = $patient->title;
                                    $data['first_name'] = $patient->first_name;
                                    $data['middle_name'] = $patient->middle_name;
                                    $data['last_name'] = $patient->last_name;
                                    $data['dob'] = $patient->dob;
                                    $data['days'] = $patient->days;
                                    $data['month'] = $patient->months;
                                    $data['year'] = $patient->years;
                                    $data['age'] = $patient->age;
                                    $data['email_id'] = $patient->email;
                                    $data['gender_id'] = $patient->gender_id;
                                    $data['gender_name'] = get_gender_by_id($patient->gender_id)->name;
                                    $data['marital_id'] = $patient->marital_id;
                                    $data['marital_name'] = get_maritals_by_id($patient->marital_id)->name;
                                    $data['occupation'] = $patient->occupation;
                                    $data['mobile_no'] = $patient->mobile;
                                    $data['company_id'] = $post_data['company_id'];
                                    $data['company_name'] = get_company_by_id($post_data['company_id'])->credit_compay;
                                    $data['department_id'] = $post_data['department_id'];
                                    $data['department_name'] = get_hospital_sub_department_by_id($post_data['department_id'])->name;
                                    $data['doctor_code'] = $post_data['doctor_code'];
                                    $data['doctor_name'] = get_member_by_code($post_data['doctor_code'])->fist_name.' '.get_member_by_code($post_data['doctor_code'])->middle.' '.get_member_by_code($post_data['doctor_code'])->last_name;
                                    $data['doctor_unit_id'] = $post_data['doctor_unit_id'];
                                    $data['doctor_unit_name'] = get_doctor_unit_by_id($post_data['doctor_unit_id'])->unit_name;
                                    $data['ward_id'] = 14;
                                    $data['ward_name'] = 'OPD';
                                    $data['consultation_type_id'] = $post_data['consultation_id'];
                                    $data['consultation_type_name'] = get_consultation_type($post_data['consultation_id'])->name;
                                    $data['consultation_fee'] = @$doc_charge_qry->consultation_fee;
                                    $data['chief_complain_id_or_provisnal_diagnostic_id'] = $post_data['chief_complain_id'];
                                    $data['chief_complain_id_or_provisnal_diagnostic_name'] = get_chief_complain_by_id($post_data['chief_complain_id'])->name;
                                    $data['remkars'] = ucfirst(@$post_data['remarks']);
                                    $data['guardian_for_id'] = $patient->guardian_of;
                                    $data['guardian_for_name'] = $patient->guardian_of;
                                    $data['guardian_name'] = $patient->guardian_name;
                                    $data['blood_group_id'] = $patient->blood_group_id;
                                    $data['blood_group_name'] = get_blood_group_id($patient->blood_group_id)->name;
                                    $data['religion_id'] = $patient->religion_id;
                                    $data['religion_name'] = get_religions_by_id($patient->religion_id)->name;
                                    $data['address'] = $patient->local_address;
                                    $data['country_id'] = $patient->country_id;
                                    $data['country_name'] = get_country_by_id($patient->country_id)->name;
                                    $data['state_id'] = $patient->state_id;
                                    $data['state_name'] = get_state_by_id($patient->state_id)->name;
                                    $data['city_id'] = $patient->city_id;
                                    $data['city_name'] = get_city_by_id(@$patient->city_id)->name;
                                    $data['area_id'] = $patient->area;
                                    $data['area_name'] = get_area_with_pin_code_by_id($patient->area)->area_name;
                                    $data['pin_code'] = $patient->pin_code;
                                    $data['pan_no'] = $patient->pan_no;
                                    $data['id_type_id'] = $patient->id_type;
                                    $data['id_type_name'] = get_id_type_by_id($patient->id_type)->name;
                                    $data['id_type_no'] = $patient->id_number;
                                    $data['patient_type'] =$patient->patient_type;
                                    $this->hospital_controller->store_data_in_hospital_service_transactions($data);
                                    ########## variable for hospital transactions
                                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                                    $uhid = $post_data['member_code'];
                                    $order_receipt_no = $hospital_receipt_no;//$post_data['receipt_no'];
                                    $department_id = $post_data['department_id'];
                                    $order_mode = 'OPD';
                                    $order_type = 'OPD Consultation';
                                    $transacton_type = 'credit';
                                    $credit = round($paid_amount);
                                    $debit = 0;
                                    $balance = round($user_hosp_wallet + $paid_amount);
                                    $payment_mode = $post_data['payment_mode'];
                                    $bank_id = $post_data['bank_id'];
                                    $cheque_date = $post_data['cheque_date'];
                                    $check_number = $post_data['check_number'];
                                    $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                                    $online_card_number = $post_data['online_card_number'];
                                    $online_bank_id = $post_data['online_bank_id'];
                                    $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                                    $remarks = 'OPD Consultation Book Successfuly.';
        
                                    $hospital_controller = new HospitalController;
                                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$op_id,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                                    ##########  credit data in opd transactions ##########
                                    ########## variable for credit opd transactions
                                    if($paid_amount==@$payable_amt)
                                    {
                                        $transaction_type = 'credit';
                                        $transaction_id = 'TXN'.time().Auth()->User()->id;
                                        $reason = 'Credit By Hospital';
                                        $credit_amount = round($paid_amount);
                                        $debit_amount = 0;
                                        $remarks = 'Add Amount for consultation by hospital.';
                                        HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                                        $opd_const_fee = $paid_amount; 
                                    }
                                    else
                                    {
                                        $opd_const_fee = ($patient->patient_type=='internal') ? (@$payable_amt - $paid_amount) :  $paid_amount; 
                                    }
                                    ##########  debit data in opd transactions ##########
                                    ########## variable for debit opd transactions
                                    $transaction_type = 'debit';
                                    $reason = 'Consultation fee';
                                    $credit_amount = 0;
                                    $debit_amount = round($opd_const_fee);
                                    $remarks = @$post_data['remarks'];
                                    HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                                    ########## update user hospital wallet
                                    // $hospital_controller->user_hospital_wallet($balance);
                                    // $new_transaction_type = 'credit';
                                    $hospital_controller->user_hospital_balance($payment_mode, $new_transaction_type="credit", round($paid_amount));
                                    ##########  send sms 
                                    $mobile = $post_data['mobile'];
                                    $msg = "Dear ".$post_data['first_name']." Your OPD Consultaton Booked successfully. UNITED";
                                    // send_mobile_sms($mobile,urlencode($msg));
                                    return $response = [
                                        'status' => 200,
                                        'msg'=> 'OPD Consultation Book Successfully.',
                                        'id'=>$last_ins_id,
                                        'other_url'=>$other_url
                                    ];
                                    // return redirect('opd/opd-consultation')->with(['success'=>'OPD Consultation Book Successfully.','other_url'=>$other_url]);
                                }
                                else
                                {
                                    return $response = [
                                        'status' => 202,
                                        'msg'=> 'Invalid Amount',
                                    ];
                                    // return redirect()->back()->with('error','Invalid Amount');
                                }
                            }
                            else
                            {
                                return $response = [
                                    'status' => 204,
                                    'msg'=> 'Invalid Amount',
                                ];
                            }
                        
                        }
                    }
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect('opd/opd-consultation')->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with('error',$transaction_qry['msg']);
            }
        }
    }
    function opd_consultation_detail(Request $request,$id,$type="")
    {
        $page_data = array("page_title" => "OPD Consultation", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result =OPD_Consultation::where(['id'=>$id])->first();
        $page_name = website_setting()->opd;
        return view("opd/$page_name",['result'=>$result,'page_data'=>$page_data,'type'=>$type]);
    }
    function opd_consultation_slip(Request $request,$id)
    {
        $result =OPD_Consultation::where(['id'=>$id])->first();
        $dompdf = new Dompdf();
        ##########  code for view pdf
        $dompdf->loadHtml(view('opd/opd_consultation_receipt',['result'=>$result]));
        $dompdf->setPaper('A4', 'portrait');   // set pdf size
        $dompdf->render();      //  render html as pdf
        $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
        return view('opd/opd_consultation_receipt');
    }
    function opd_consultation_print(Request $request,$id)
    {
        $page_data = array("page_title" => "OPD Consultation", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result =OPD_Consultation::where(['id'=>$id])->first();
        $page_name = website_setting()->opd; 
        return view("opd/$page_name",['result'=>$result,'page_data'=>$page_data]);
    }
    function opd_consultation_receipt(Request $request)
    {
        if($data = $request->all())
        {
            $result =OPD_Consultation::where(['op_id'=>$data['opid'],'id'=>$data['id']])->first();
            if($result)
            {
                $dompdf = new Dompdf();
                ##########  code for view pdf
                // $dompdf->loadHtml(view('opd/opd_consultation_receipt',['result'=>$result]));
                // $dompdf->setPaper('A4', 'portrait');   // set pdf size
                // $dompdf->render();      //  render html as pdf
                // $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
                // return view('opd/opd_consultation_receipt');
                ##########  code for download pdf
                $pdf_view = PDF::loadview('opd/opd_consultation_receipt',['result'=>$result]);
                $name_pdf = $data['opid'];
                return $pdf_view->download($name_pdf.".pdf");
            }
            else
            {
                return redirect()->back()->with('error','Invalid IPID please try again latter.');
            }
        }
    }
    function get_result_for_opd_table_search(Request $request)
    {
        $data = $request->all();
        
        $search_query = DB::table('opd_consultations as oc');
        if($data['search_opid']!='')
        {
            $search_query->where("op_id","like","%".$data['search_opid']."%");
        }
        if($data['search_uhid']!='')
        {
            $search_query->where("member_code","like","%".$data['search_uhid']."%");
        }
        if($data['search_patient']!='')
        {
            $search_query->where("first_name","like","%".$data['search_patient']."%");
        }
        if($data['search_create_at']!='')
        {
            $search_query->where("created_at","like","%".$data['search_create_at']."%");
        }
        $results = $search_query
                   ->select('oc.member_code','oc.op_id','oc.created_at',
                    'p.title','p.first_name','p.middle_name','p.last_name',
                    'tm.credit_compay'
                   )
                   ->leftJoin('patients as p','oc.member_code','=','p.patient_code')
                   ->leftJoin('tpa_masters as tm','oc.company_id','=','tm.id')
                   ->limit(10)
                   ->get();
        $output = '';
        $i=1;
        foreach($results as $result)
        {
            $output .= '
            <tr class="odd gradeX">
                <td nowrap>'.$i++.'</td>
                <td nowrap><a href="javascript:void(0)" class="get_opd_data add_btn" data-opid="'.@$result->op_id.'" data-uhid="'.@$result->member_code.'">'.$result->op_id.'</a></td>
                <td nowrap>'.$result->member_code.'</td>
                <td nowrap>'.
                    @$result->title.' '.
                    @$result->first_name.' '.
                    @$result->middle_name.' '.
                    @$result->last_name
                .'</td>
                <td nowrap>'.$result->credit_compay.'</td>
                <td nowrap>'.@$result->created_at.'</td>
            </tr>
            ';
        }
        echo count($results);
        echo $output;
        
    }
    function opd_services(Request $request)
    {
        $page_data = array("page_title" => "OPD Services", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        
        $results =OPD_Consultation::select('op_id','member_code','first_name','middle_name','last_name','company_id','created_at','department_id')->whereBetween('created_at',[$this->current_from_date,$this->current_to_date])->whereIn('status',[0,1])->where(['consultation_type'=>Auth()->User()->user_type])->orderBy('id','DESC')->paginate(5000);
        return view('opd/opd_services',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_opd_data(Request $request)
    {
        $data = $request->all();
        $service_session_id = $request->session()->get('service_session_id');
        OPD_cart::where(['service_session_id'=>$service_session_id])->delete();
        $result = OPD_Consultation::where(['op_id'=>$data['opid']])->first();
        $company = DB::table('tpa_masters')->select('id','credit_compay','opd_service_discount')->where('id',$result->company_id)->first();
        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',$result->department_id)->first();
        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',$result->doctor_id)->first();
        ##########  check opd package
        $opdWard = "14";
        $defineGroups = DB::table('mediclaim_define_groups')->select('id','company_id','ward_id','group_name','group_code')->where(['company_id'=>$result->company_id,'ward_id'=>14])->get();
        $defineGroupStatus = 0;
        if(count($defineGroups)>0)
        {
            $defineGroupStatus = 1;
            $defineGroupOutput = '';
            $definePackageOutput = '';
            $defineGroupIds = [];
            $defineGroupOutput .= '<option value="">~~ Select One ~~</option>';
            foreach($defineGroups as $defineGroup)
            {
                $defineGroupIds[] = $defineGroup->group_code;
                $defineGroupOutput .= '<option value="' . $defineGroup->group_code . '">' . $defineGroup->group_name . '</option>';
            } 
            $definePackages = DB::table('mediclaim_define_packages')->whereIn('group_code',$defineGroupIds)->where(['status'=>1])->get();
            $definePackageOutput .= '<option value="">~~ Select One ~~</option>';
            foreach($definePackages as $definePackage)
            {
                $definePackageOutput .= '<option value="' . $definePackage->id . '">' . $definePackage->package_name . '</option>';
            } 
        }
        else
        {
            $defineGroupStatus = 0;
        }
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$result,
                'company_name'=>@$company->credit_compay,
                'doctor'=>@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name,
                'department'=>@$dept->name,
                'outside_doctor'=>strtoupper(@$result->outside_doctor),
                'department_id'=>@$result->department_id,
                'company_id'=>@$result->company_id,
                'chief_complain'=>get_chief_complain_by_id($result->chief_complain_id)->name,
                'referred_type' => @get_referral_types(@$result->referred_type_id)->name,
                'referred_by' => @get_referral_by_masters(@$result->referred_by_id)->name,
                'referred_by_code' => @get_referral_by_masters(@$result->referred_by_id)->member_code,
                'referred_by_id' => @$result->referred_by_id,
                'defineGroupOutput'=> @$defineGroupOutput,
                'definePackageOutput'=> @$definePackageOutput,
                'defineGroupStatus'=>$defineGroupStatus,
                'opd_service_discount_status'=>$company->opd_service_discount,
                'msg'=>'Valid data'
            ];
        }
        else
        {
            $response = [
                'status'=>404,
                'data'=>'',
                'msg'=>'Invalid Valid data'
            ];
        }
        return json_encode($response);
    }
    function get_services_head_by_billing_head_id(Request $request)
    {
        $data = $request->all();
        $results = DB::table('service_heads')->where('billing_head_id',$data['billing_head_id'])->get();
        if($results)
        {
            $output = '';
            $output .= '<option value="">~~ Select Service Head ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->name.'</option>';
            }
            echo $output;
        } 
    }
    function get_services_by_service_head_id(Request $request)
    {
        $data = $request->all();
        $results = DB::table('service_masters')->where('service_head_id',$data['service_head_id'])->get();
        if($results)
        {
            $output = '';
            $output .= '<option value="">~~ Select Service ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->service_name.'</option>';
            }
            echo $output;
        } 
    }
    ########## function for opd services    ##########
     ##########  function for opd service   
    function get_opd_service_chages_by_service_master_id(Request $request)
    {

        $data = $request->all();
        $patient = DB::table('patients')->select('patient_code','scheme_id')->where(['patient_code'=>$data['uhid']])->first();
        ########## check company is dependent or not
        $company = get_company_by_id($patient->scheme_id);
        if($company->dependent==NULL)
        {
            $company_id = $patient->scheme_id;
        }
        else
        {
            $company_id = $company->dependent;
        }
        $service_head = DB::table('service_heads')->where(['id'=>$data['service_head_id']])->first();
        $billing_head = DB::table('billing_head_masters')->where(['id'=>$service_head->billing_head_id])->first();
        ########## get soc service master discount
        $soc_service_master_discount = DB::table('soc_service_master_discounts')->where(['company_id'=>@$company_id,'billing_head_id'=>$billing_head->id,'service_head_id'=>$service_head->id,'service_master_id'=>$data['service_master_id'],'ward_master_id'=>14])->first();
        
        ########## get soc service charges
        $result = DB::table('soc_services')->where(['company_id'=>@$company_id,'billing_head_id'=>$billing_head->id,'service_head_id'=>$service_head->id,'service_master_id'=>$data['service_master_id'],'ward_id'=>14])->first();

        if(@$soc_service_master_discount->discount_type==null)
        {
            $net_soc_charge = @$result->soc_charge;
        }
        else
        {
            if(@$soc_service_master_discount->discount_type=='percent')
            {
                $discount_amt = (@$result->soc_charge * @$soc_service_master_discount->discount_amt)/100;
                $net_soc_charge = @$result->soc_charge - $discount_amt;
            }
            if(@$soc_service_master_discount->discount_type=='fixed')
            {
                $discount_amt = @$soc_service_master_discount->discount_amt;
                $net_soc_charge = @$result->soc_charge - $discount_amt;
            }
        }
        
        $send_data = [
            'service_head_name' => $service_head->name,
            'service_head_id'=> $service_head->id,
            'billing_head_name'=> $billing_head->name,
            'billing_head_id' =>$billing_head->id,
            'soc_service_charge'=>@$result->soc_charge,
            'net_soc_charge'=>$net_soc_charge,
        ];
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$send_data,
                'service_charge'=>$result->soc_charge,
                'msg'=>'Valid data'
            ];
        }
        else
        {
            $response = [
                'status'=>404,
                'data'=>'',
                'msg'=>'Invalid Valid data'
            ];
        }
        return json_encode($response);
    }
    function get_opd_service_chages(Request $request)
    {
        $data = $request->all();
        $result = DB::table('soc_services')->where(['company_id'=>$data['company_id'],'billing_head_id'=>$data['billing_head_id'],'service_head_id'=>$data['service_head_id'],'service_master_id'=>$data['service_id'],'ward_id'=>14])->first();
        
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$result,
                'service_charge'=>$result->soc_charge,
                'msg'=>'Valid data'
            ];
        }
        else
        {
            $response = [
                'status'=>404,
                'data'=>'',
                'msg'=>'Invalid Valid data'
            ];
        }
        return json_encode($response);
    }
    function store_service_data_in_session(Request $request)
    {
        $post_data = $request->all();
        if($service_session_id = $request->session()->get('service_session_id'))
        {
            $service_session_id = $request->session()->get('service_session_id');
        }
        else
        {
            $service_session_id = $request->session()->put('service_session_id', mt_rand(00000000,99999999));
            $service_session_id = $request->session()->get('service_session_id');
        }
        // get current date with time
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d"))); 
        // get service master row
        $service_row = get_service_master($post_data['service_id']);
        // get today opd service cart row with join service master
        $get_opd_service_cart_today_row = DB::table('opd_service_carts')
                                          ->join('service_masters','opd_service_carts.service_master_id','=','service_masters.sm_code')
                                          ->where(['uhid'=>$post_data['cart_uhid'],'opid'=>$post_data['cart_opid'],'opd_service_carts.company_id'=>$post_data['company_id'],'opd_service_carts.billing_head_id'=>$post_data['billing_head_id'],'opd_service_carts.service_head_id'=>$post_data['service_head_id'],'opd_service_carts.service_master_id'=>$service_row->sm_code,'opd_service_carts.status'=>1])->whereBetween('opd_service_carts.created_at',[$from_date,$to_date])->first();
        // check opd service cart row already inserted or not
        $opd_cart_qry = OPD_cart::where(['service_session_id'=>$service_session_id,'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_id']])->first();

        //$get_soc_charge = DB::table('soc_services')->where(['company_id'=>$post_data['company_id'],'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_master_id'],'ward_id'=>14])->first();
        
        // if opd cart row is true or opd service cart row inseration mode is single then reject
        if($opd_cart_qry==true || $get_opd_service_cart_today_row->inseration_mode=='single')
        {
            $response = [
                'status'=>201,
                'msg'=>'Services already Inserted.'
            ];
        }
        else
        {
            // check quantity & service cost
            if($post_data['quantity']>0 && ($post_data['opd_service_charge']>0 || $post_data['net_opd_service_charge']>0))
            {
                 // if all condition is false then insert data
                $db = new OPD_cart;
                $db->uhid = $post_data['cart_uhid'];
                $db->opid = $post_data['cart_opid'];
                $db->company_id = $post_data['company_id'];
                $db->billing_head_id = $post_data['billing_head_id'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_master_id = $post_data['service_id'];
                $db->doctor_code = $post_data['doctor_code'];
                $db->qunatity = $post_data['quantity'];
                $db->service_charge = $post_data['opd_service_charge'];
                $db->opd_service_charge = $post_data['net_opd_service_charge'];
                $db->service_session_id = $service_session_id;
                $db->save();
                $response = [
                    'status'=>200,
                    'msg'=>'Services Added successfully.'
                ];
            }
            else
            {
                $response = [
                    'status'=>203,
                    'msg'=>'Invalid Quantity or Serive charge.',
                ];
            }
        }
        return json_encode($response);
    }
    function remove_opd_cart(Request $request)
    {
        $cart_id = $request->get('cart_id');
        $service_session_id = $request->session()->get('service_session_id');
        OPD_cart::where(['service_session_id'=>$service_session_id,'id'=>$cart_id])->delete();
        $response = [
            'status'=>200,
            'msg'=>'Services cart item remove successfully.'
        ];
        return json_encode($response);
    }
    function store_opd_services(Request $request)
    {
        if($data = $request->all())
        {
            
            $request->validate([
                'cart_uhid'  => 'required',
                'cart_opid'  => 'required',
                'paid_amount'  => 'required | integer',
                'payment_mode'  => 'required',
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $data,$response) {
                $uhid = $data['cart_uhid'];
                $req_id = $data['cart_opid'];
                $service_session_id = $request->session()->get('service_session_id');
                ##########   get patient row
                $patientQry = get_patient_by_patient_code($data['cart_uhid']);
                ##########   get opd consultation row
                $consultQry = get_opd_consultation_row_by_opid($data['cart_opid']);
                ##########  get opd consultation compnay details
                $consult_company = get_company_by_id($consultQry->company_id);
                ##########  get opd cart results
                $get_demo_carts = OPD_cart::where(['service_session_id'=>$service_session_id,'uhid'=>$data['cart_uhid'],'opid'=>$data['cart_opid'],'company_id'=>$data['company_id']])->get();
                ########## check patient type is matched with user type if it is not match then don't book service
                if($patientQry->patient_type!=Auth()->User()->user_type)
                {
                    return redirect()->back()->with('error','This Patient is '.$patientQry->patient_type.', You are not allowed Book Services.');
                }
                ###########  check patient type is external or internal for paid amount
                if($patientQry->patient_type=='external')
                {
                    $data['paid_amount'] = 0;
                }
                if($patientQry->patient_type=='internal')
                {
                    $data['paid_amount'] = $data['paid_amount'];
                }
                if(count($get_demo_carts)>0)
                {
                    
                    $cart_array = $get_demo_carts->toArray(); 
                    $total_amt =  round(array_sum(array_column($cart_array, 'opd_service_charge')));
                    // calcuate discount amount
                    if(@$data['opd_discount_type']=='percent')
                    {
                        $net_service_discount = ($total_amt * $data['opd_discount_type_amt'])/100;                              
                        $discount_in_percent = $data['opd_discount_type_amt'];
                    }
                    if(@$data['opd_discount_type']=='fixed')
                    {
                        $net_service_discount = $data['opd_discount_type_amt'];
                        $discount_in_percent = ($data['opd_discount_type_amt']/$total_amt)*100;                    
                    }
                    if(((($total_amt - $data['paid_amount'] - $net_service_discount)==0) && $consult_company->opd_service_discount=='false') || (($net_service_discount >= 0) && $consult_company->opd_service_discount=='true') || $patientQry->patient_type=='external' || $data['patient_type']=='walk_in_patient')
                    {
                        $consult_short_type = ($patientQry->patient_type=='internal') ? "INT" : "EXT";
                        if($data['patient_type']=='walk_in_patient')
                        {
                            // $opid = $data['cart_opid'];//get_patient_current_opid('WPID', 'opd_consultations');
                            $opid = get_patient_current_opid('WPID', 'opd_consultations');
                            $opd_qry = OPD_Consultation::select('id','op_id')->where(['op_id'=>$opid])->first();
                            if($opd_qry == true)
                            {
                                return $response = [
                                    'status' => 201,
                                    'msg'=> 'Invalid walking Patient.',
                                ];
                                die();
                            }
                            // genrate qr code for opd consultation
                            $qr_code_name = time().mt_rand(00,99);
                            $qrcode=$qr_code_name.'.png';
                            $path= website_setting()->assets.'/qr_code/opd_consultation/'.$qr_code_name.'.png';
                            QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                            // insert data for opd consultation
                            
                            $db = new OPD_Consultation;
                            $db->bill_no = get_today_order_id('CACCS', 'opd_consultations');
                            $db->receipt_no = get_today_order_id('OPDRCPT', 'opd_consultations');
                            $db->appointment_number = get_today_order_id('OPD/CONST', 'opd_consultations');
                            $db->member_code = $data['cart_uhid'];
                            $db->op_id = $opid;
                            $db->qr_code = $qrcode;
                            $db->first_name = $patientQry->first_name;
                            $db->middle_name = $patientQry->middle_name;
                            $db->last_name = $patientQry->last_name;
                            $db->email = $patientQry->email;
                            $db->mobile = $patientQry->mobile;
                            $db->gender = $patientQry->gender_id;
                            $db->age = $patientQry->age;
                            $db->local_address = $patientQry->local_address;
                            $db->area = $patientQry->area;
                            $db->pin_code = $patientQry->pin_code;
                            $db->company_id = $patientQry->scheme_id;
                            $db->ref_letter_no = $patientQry->ref_letter_no;
                            $db->id_card_no = $patientQry->id_card_no;
                            $db->department_id = $data['walk_in_department_id'];
                            $db->doctor_id = $data['walk_in_doctor_code'];
                            $db->outside_doctor = $data['outsider_doctor'];
                            $db->doctor_unit_id = $patientQry->patient_type;
                            $db->referred_by_id = $data['referred_by_master_id'];
                            $db->opd_wallet_balance = 0;
                            $db->consultation_type = $patientQry->patient_type;
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->timestamp = time();
                            $db->save();
                        }
                        else
                        {
                            $opid = $data['cart_opid'];
                        }
                        if($data['paid_amount']>0)
                        {
                            $recpt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                        }
                        else
                        {
                            $recpt_no = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/OPD/REC/NO'.$consult_short_type, 'opd_services');
                        }
                        
                        $hospital_bill_no = global_hospital_bill_no(); 
                        // $request_id = get_today_order_id('REQ/OPD', 'request_sample_collections');
                        $request_id = get_today_order_id('REQ/OPD/SER/'.$consult_short_type, 'request_sample_collections');
                        $i = 0;
                        $link_module_status = 0;
                        $lab_module_flag = 0;
                        $diagnostic_module_flag = 0;
                        $link_module_id='';
                        $link_module_name='';
                        $service_type = 'OPD';
                        $total_scheme_discount = 0;
                        $opd_service_cart_order_id = array();
                        
                        
                        $total_opd_service_charge = 0;
                        foreach($get_demo_carts as $get_demo_cart)
                        {
                            $cart_request_id = $request_id.'/'.$i++;
                            $cart_request_id = $request_id;
                            $doctoryQry = get_member_by_code($get_demo_cart->doctor_code);
                            ##########  variable for insert data in opd service cart.
                            $link_module_id = get_service_head($get_demo_cart->service_head_id)->link_services;
                            $link_module_name = @get_link_modules_by_id($link_module_id)->name;
                            // $total_amt += $get_demo_cart->opd_service_charge;
                            $total_scheme_discount += $get_demo_cart->service_charge - $get_demo_cart->opd_service_charge;
                            $cart_order_id = time().Auth()->User()->id.$i++;
                            array_push($opd_service_cart_order_id, $cart_order_id);
                            if($link_module_id !='' && $link_module_name!='')
                            {
                                $link_module_status = 1;
                                // if link module is lab 
                                if($link_module_id==1)
                                {
                                    $lab_module_flag = 1;
                                    $lab_link_module_id = $link_module_id;
                                    $lab_link_module_name = $link_module_name;
                                    $link_module_code = "Laboratory";
                        
                                }
                                // if link module is diagnostic
                                if($link_module_id==2)
                                {
                                    $diagnostic_module_flag = 1;
                                    $diagnostic_link_module_id = $link_module_id;
                                    $diagnostic_link_module_name = $link_module_name;
                                    $link_module_code = "Diagnostic";
                                }
                            }
                            ########## insert data in opd service cart.
                            $opd_service_cart_row_order_id = 'OPD/SER/'.$cart_order_id;
                            $db = new OPD_Service_cart;
                            $db->receipt_no = $recpt_no;
                            $db->request_id = $cart_request_id;
                            $db->order_id = $opd_service_cart_row_order_id;
                            $db->link_module_id = $link_module_id;
                            $db->link_module_name = $link_module_name;
                            $db->uhid = $get_demo_cart->uhid;
                            $db->opid = $opid;//$get_demo_cart->opid;
                            $db->company_id = $get_demo_cart->company_id;
                            $db->billing_head_id = $get_demo_cart->billing_head_id;
                            $db->service_head_id = $get_demo_cart->service_head_id;
                            $db->service_master_id = get_service_master($get_demo_cart->service_master_id)->sm_code;
                            $db->doctor_code = $get_demo_cart->doctor_code;
                            $db->qunatity = $get_demo_cart->qunatity;
                            $db->service_charge = round($get_demo_cart->service_charge);
                            $db->scheme_discount = round($get_demo_cart->service_charge - $get_demo_cart->opd_service_charge);
                            $db->opd_service_charge = round($get_demo_cart->opd_service_charge);
                            $db->service_type = $patientQry->patient_type;
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->timestamp = time();
                            $last_ins_id = DB::getPDO()->lastInsertId();
                            $total_opd_service_charge += round($get_demo_cart->opd_service_charge); 
                            ##########  if patient is internal
                            if($patientQry->patient_type=='internal')
                            {
                                ##########  variable for opd service as per patient is internal
                                $opd_service_paid_amount = round($data['paid_amount']);
                                ##########  share discount if discount is available
                                if($data['opd_discount_type']=='percent' || $data['opd_discount_type']=='fixed')
                                {
                                    $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'OPD'])->first();
                                    if($discount_status->permission=='direct')
                                    {
                                        if($data['opd_discount_type']=='percent')
                                        {
                                            $discount_amt = ($get_demo_cart->opd_service_charge*$data['opd_discount_type_amt'])/100;
                                        }
                                        if($data['opd_discount_type']=='fixed')
                                        {
                                            // $discount_amt = $data['opd_discount_type_amt'];
                                            $discount_percent = ($data['opd_discount_type_amt'] / $total_amt) * 100;
                                            $discount_amt = ($get_demo_cart->opd_service_charge*number_format($discount_percent,2))/100;
                                        }
                                        $db->discount_status = 2;
                                        $db->discount_type = $data['opd_discount_type'];
                                        $db->discount_type_amount = $data['opd_discount_type_amt'];
                                        $db->net_discount_amount = round($discount_amt);
                                        $db->discount_by_user_id = Auth()->User()->id;
                                        $db->discount_by_user_name =Auth()->User()->name;
                                        $db->discount_remarks = 'Direct Discount Applied.';
                                        $db->discount_date = time();
                                    }
                                }
                            }
                            ##########  if patient is external make discount 100 percent
                            if($patientQry->patient_type=='external')
                            {
                                ##########  variable for opd service as per patient is external
                                $opd_service_paid_amount = 0;
                                $db->discount_status = 2;
                                $db->discount_type = 'percent';
                                $db->discount_type_amount = 100;
                                $db->net_discount_amount = round($get_demo_cart->opd_service_charge);
                                $db->discount_by_user_id = Auth()->User()->id;
                                $db->discount_by_user_name =Auth()->User()->name;
                                $db->discount_remarks = 'Direct Discount Applied.';
                                $db->discount_date = time();
                            }
                            $db->save();
                            if($patientQry->patient_type=='external')
                            {
                                if($link_module_status==1)
                                {
                                    //  if link $link_module_id == 1 insert data in lab reporting.
                                    if($link_module_id==1)
                                    {
                                        $labData['recpt_no'] = $recpt_no;
                                        $labData['request_id'] = $request_id;
                                        $labData['service_type'] = 'OPD';
                                        $labData['uhid'] = $get_demo_cart->uhid;
                                        $labData['ipid_opid'] = $opid;//$get_demo_cart->opid;
                                        $labData['patient_name'] = $patientQry->first_name.' '.$patientQry->middle_name.' '.$patientQry->last_name;
                                        $labData['patient_age'] = $patientQry->age;
                                        $labData['patient_gender'] = $patientQry->gender_id;
                                        $labData['doctor_code'] = $get_demo_cart->doctor_code;
                                        $labData['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                                        $labData['department_id'] = $consultQry->department_id;
                                        $labData['department_name'] = get_hospital_sub_department_by_id($consultQry->department_id)->name;
                                        $labData['unit_id'] = $consultQry->doctor_unit_id;
                                        $labData['unit_name'] = get_doctor_unit_by_id($consultQry->doctor_unit_id)->unit_name;
                                        $labData['company_id'] = $consultQry->company_id;
                                        $labData['company_name'] = get_company_by_id($consultQry->company_id)->credit_compay;
                                        $labData['ward_id'] = 14;
                                        $labData['ward_name'] = 'OPD';
                                        $labData['patient_type'] = $patientQry->patient_type;
                                        ##########  data for disgnostic reporting table
                                        $labData['cart_order_id'] = $cart_order_id;
                                        $labData['service_head_id'] = $get_demo_cart->service_head_id;
                                        $labData['service_id'] = get_service_master($get_demo_cart->service_master_id)->sm_code;
                                        $labData['service_name'] = get_service_master($get_demo_cart->service_master_id)->service_name;
                                        
                                        HospitalController::storeLabDataforExternalPatient($labData);
                                    }
                                    //  if link $link_module_id == 2 insert data in diagnostic reporting.
                                    if($link_module_id==2)
                                    {
                                        ########## data for diagnostic reporting table
                                        $disanostic_data['receipt_no'] = $recpt_no;
                                        $disanostic_data['request_id'] = $request_id;
                                        $disanostic_data['service_type'] = 'OPD';
                                        $disanostic_data['uhid'] = $get_demo_cart->uhid;
                                        $disanostic_data['ipid_opid'] = $opid;//$get_demo_cart->opid;
                                        $disanostic_data['patient_name'] = $patientQry->first_name.' '.$patientQry->middle_name.' '.$patientQry->last_name;
                                        $disanostic_data['doctor_code'] = $get_demo_cart->doctor_code;
                                        $disanostic_data['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                                        $disanostic_data['department_id'] = $consultQry->department_id;
                                        $disanostic_data['department_name'] = get_hospital_sub_department_by_id($consultQry->department_id)->name;
                                        $disanostic_data['company_id'] = $consultQry->company_id;
                                        $disanostic_data['company_name'] = get_company_by_id($consultQry->company_id)->credit_compay;
                                        $disanostic_data['ward_id'] = 14;
                                        $disanostic_data['ward_name'] = 'OPD';
                                        $disanostic_data['patient_type'] = $patientQry->patient_type;
                                        ##########  data for disgnostic reporting table
    
                                        $disanostic_data['cart_request_id'] = $cart_request_id;
                                        $disanostic_data['service_head_id'] = $get_demo_cart->service_head_id;
                                        $disanostic_data['service_id'] = get_service_master($get_demo_cart->service_master_id)->sm_code;
                                        $disanostic_data['service_name'] = get_service_master($get_demo_cart->service_master_id)->service_name;
                                        
                                        HospitalController::storeDianosticDataforExternalPatient($disanostic_data);
                                    }
    
                                    //  if link $link_module_id == 5 insert data in OT reporting.
                                }
                            }

                            ########## store data in token
                            if($patientQry->patient_type=='internal')
                            {
                                $insToken = new Hospital_token;
                                $insToken->uid = Str::uuid()->toString();
                                $insToken->token_no = get_today_order_id('TOKEN/NO', 'hospital_tokens');
                                $insToken->token_for = $link_module_code.'Service';
                                $insToken->token_for_receipt_no = $hospital_bill_no;
                                $insToken->cart_order_id = $opd_service_cart_row_order_id;
                                $insToken->uhid = $get_demo_cart->uhid;
                                $insToken->ipid_opid = $opid;
                                $insToken->link_module_id = $link_module_id;
                                $insToken->patient_type = $patientQry->patient_type;
                                $insToken->assign_no = 0;
                                $insToken->center_code = Auth()->User()->center_code;
                                $insToken->created_by_id = Auth()->User()->id;
                                $insToken->created_by_name = Auth()->User()->name;
                                $insToken->status = 0;
                                $insToken->time_stamps = time();
                                $insToken->save();
                            }
                            ##########  insert data in hospital service transaction
                            
                            $dataHST['patient_mode'] = $this->order_mode;
                            $dataHST['transaction_for'] = 'OPD Service';
                            $dataHST['transaction_for_type'] ='';
                            $dataHST['transaction_for_id'] = $db->id;
                            $dataHST['transaction_for_no'] = $cart_order_id;
                            $dataHST['uhid_wpid'] = $get_demo_cart->uhid;
                            $dataHST['ipid_opid'] = $opid;//$get_demo_cart->opid;
                            $dataHST['title_id'] = $patientQry->title;
                            $dataHST['title_name'] = $patientQry->title;
                            $dataHST['first_name'] = $patientQry->first_name;
                            $dataHST['middle_name'] = $patientQry->middle_name;
                            $dataHST['last_name'] = $patientQry->last_name;
                            $dataHST['dob'] = $patientQry->dob;
                            $dataHST['days'] = $patientQry->days;
                            $dataHST['month'] = $patientQry->months;
                            $dataHST['year'] = $patientQry->years;
                            $dataHST['age'] = $patientQry->age;
                            $dataHST['email_id'] = $patientQry->email;
                            $dataHST['gender_id'] = $patientQry->gender_id;
                            $dataHST['gender_name'] = get_gender_by_id($patientQry->gender_id)->name;
                            $dataHST['marital_id'] = $patientQry->marital_id;
                            $dataHST['marital_name'] = get_maritals_by_id($patientQry->marital_id)->name;
                            $dataHST['occupation'] = $patientQry->occupation;
                            $dataHST['mobile_no'] = $patientQry->mobile;
                            $dataHST['company_id'] = $consultQry->company_id;
                            $dataHST['company_name'] = get_company_by_id($consultQry->company_id)->credit_compay;
                            
                            $dataHST['department_id'] = $consultQry->department_id;
                            $dataHST['department_name'] = get_hospital_sub_department_by_id($consultQry->department_id)->name;
                            $dataHST['doctor_code'] = $get_demo_cart->doctor_code;
                            $dataHST['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                            $dataHST['doctor_unit_id'] = $consultQry->doctor_unit_id;
                            $dataHST['doctor_unit_name'] = get_doctor_unit_by_id($consultQry->doctor_unit_id)->unit_name;
                            $dataHST['ward_id'] = 14;
                            $dataHST['ward_name'] = 'OPD';
                            $dataHST['bed_id'] = get_ipd_consultations_by_id($get_demo_cart->ipid)->bed_id;
                            $dataHST['bed_name'] = get_ipd_consultations_by_id($get_demo_cart->ipid)->bed_name;
                                $dataHST['chief_complain_id_or_provisnal_diagnostic_id'] = $consultQry->chief_complain_id;
                            $dataHST['chief_complain_id_or_provisnal_diagnostic_name'] = get_chief_complain_by_id($consultQry->chief_complain_id)->name;
                            $dataHST['remkars'] = ucfirst(@$post_data['remarks']);
                            $dataHST['guardian_for_id'] = $patientQry->guardian_of;
                            $dataHST['guardian_for_name'] = $patientQry->guardian_of;
                            $dataHST['guardian_name'] = $patientQry->guardian_name;
                            $dataHST['blood_group_id'] = $patientQry->blood_group_id;
                            $dataHST['blood_group_name'] = get_blood_group_id($patientQry->blood_group_id)->name;
                            $dataHST['religion_id'] = $patientQry->religion_id;
                            $dataHST['religion_name'] = get_religions_by_id($patientQry->religion_id)->name;
                            $dataHST['address'] = $patientQry->local_address;
                            $dataHST['country_id'] = $patientQry->country_id;
                            $dataHST['country_name'] = get_country_by_id($patientQry->country_id)->name;
                            $dataHST['state_id'] = $patientQry->state_id;
                            $dataHST['state_name'] = get_state_by_id($patientQry->state_id)->name;
                            $dataHST['city_id'] = $patientQry->city_id;
                            $dataHST['city_name'] = get_city_by_id(@$patientQry->city_id)->name;
                            $dataHST['area_id'] = $patientQry->area;
                            $dataHST['area_name'] = get_area_with_pin_code_by_id($patientQry->area)->area_name;
                            $dataHST['pin_code'] = $patientQry->pin_code;
                            $dataHST['pan_no'] = $patientQry->pan_no;
                            $dataHST['id_type_id'] = $patientQry->id_type;
                            $dataHST['id_type_name'] = get_id_type_by_id($patientQry->id_type)->name;
                            $dataHST['id_type_no'] = $patientQry->id_number;
                            $dataHST['billing_head_id'] = $get_demo_cart->billing_head_id;
                            $dataHST['billing_head_name'] = get_billing_head($get_demo_cart->billing_head_id)->name;
                            $dataHST['service_head_id'] = $get_demo_cart->service_head_id;
                            $dataHST['service_head_name'] = get_service_head($get_demo_cart->service_head_id)->name;
                            $dataHST['service_master_code'] = get_service_master($get_demo_cart->service_master_id)->sm_code;
                            $dataHST['service_master_name'] = get_service_master($get_demo_cart->service_master_id)->service_name;
                            $dataHST['ward_master_id'] = $get_demo_cart->ward_master_id;
                            $dataHST['ward_master_name'] = get_ward_master_by_id($get_demo_cart->ward_master_id)->name;
                            $dataHST['qunatity'] = $get_demo_cart->qunatity;
                            $dataHST['discount_percent'] = $cart_service_discount_type_amount;
                            $dataHST['discount_amount'] = round($cart_service_discount_amount);
                            $dataHST['service_charge'] = round($get_demo_cart->service_charge);
                            $dataHST['ipd_opd_service_charge'] = round($get_demo_cart->opd_service_charge);
                            $dataHST['patient_type'] = $patientQry->patient_type;
                            $this->hospital_controller->store_data_in_hospital_service_transactions($dataHST);
    
                            ########## share distribution for doctor & referral member  ##########
                            ##########  variable for doctor & referral share distribution
                            if($patientQry->patient_type=='internal')
                            {
                                $doctor_code = $get_demo_cart->doctor_code;
                                $order_mode = 'OPD';
                                $order_type = 'OPD Service Comission';
                                $transacton_type = 'credit';
                                ##########  doctor share distribution
                                $get_doctor_service_master_shares = DB::table('doctor_service_master_shares')->where(['doctor_code'=>$get_demo_cart->doctor_code,'billing_head_id'=>$get_demo_cart->billing_head_id,'service_head_id'=>$get_demo_cart->service_head_id,'service_master_id'=>$get_demo_cart->service_master_id])->first();
                                if(@$get_doctor_service_master_shares->discount_type==null)
                                {
                                    $doctor_commission = 0;
                                }
                                else
                                {
                                    if(@$get_doctor_service_master_shares->discount_type=='percent')
                                    {
                                        $doctor_commission = (@$get_demo_cart->opd_service_charge * @$get_doctor_service_master_shares->discount_amt)/100;
                                    }
                                    if(@$get_doctor_service_master_shares->discount_type=='fixed')
                                    {
                                        $doctor_commission = @$get_demo_cart->opd_service_charge - @$get_doctor_service_master_shares->discount_amt;
                                    }
                                }
                                $doctor_credit = round($doctor_commission);
                                $doctor_debit = 0;
                                $doctor_remarks = 'Add Balance in doctor account';
                                HospitalController::store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks);
                                ##########  referal share distribution
                                if($data['referred_by_master_id']!=null && $data['referred_by_master_code'] !=null)
                                {
                                    $get_referral_service_master_shares = DB::table('referral_service_master_shares')->where(['referral_member_code'=>$data['referred_by_master_code'],'billing_head_id'=>$get_demo_cart->billing_head_id,'service_head_id'=>$get_demo_cart->service_head_id,'service_master_id'=>$get_demo_cart->service_master_id])->first();
                                    if(@$get_referral_service_master_shares->discount_type==null)
                                    {
                                        $referral_commission = 0;
                                    }
                                    else
                                    {
                                        if(@$get_referral_service_master_shares->discount_type=='percent')
                                        {
                                            $referral_commission = ($get_demo_cart->opd_service_charge * @$get_referral_service_master_shares->discount_amt)/100;
                                        }
                                        if(@$get_referral_service_master_shares->discount_type=='fixed')
                                        {
                                            $referral_commission = $get_demo_cart->opd_service_charge - @$get_referral_service_master_shares->discount_amt;
                                        }
                                    }
                                    $referral_code = $data['referred_by_master_code'];
                                    $referral_credit = round($referral_commission);
                                    $referral_debit = 0;
                                    $referral_remarks = 'Add Balance in referral account';
                                    HospitalController::store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks);
                                }
                            }
                        }
                        $opd_balance_amount = 0;
                        if($patientQry->patient_type=='internal')
                        {
                            $opd_balance_amount = ($data['paid_amount']!=0) ? $data['paid_amount'] : $data['other_discount_amount'];                    
                            $opd_service_paid_amt = $data['paid_amount'];
                        }
                        if($patientQry->patient_type=='external')
                        {
                            $opd_balance_amount = 0;
                            $opd_service_paid_amt = $total_opd_service_charge;
                        }
                        // make qr code for opd service
                        $qr_code_name = time().mt_rand(00,99);
                        $qrcode=$qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/opd_services/'.$qr_code_name.'.png';
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                        // insert opd service data 
                        $opd_service = new OPD_Service;
                        $opd_service->receipt_no = $recpt_no;
                        $opd_service->request_id = $request_id;
                        $opd_service->qr_code = $qrcode;
                        $opd_service->uhid = $data['cart_uhid'];
                        $opd_service->opid = $opid;//$data['cart_opid'];
                        $opd_service->company_id = $data['company_id'];
                        $opd_service->total_amt = round($total_amt);
                        $opd_service->scheme_discount_amt = round(@$total_scheme_discount);
                        $opd_service->total_charge = round($total_opd_service_charge);
                        $opd_service->paid_amt = round($opd_service_paid_amount);
                        $opd_service->balance_amt = round($opd_balance_amount);
                        $opd_service->payment_mode = $data['payment_mode'];
                        $opd_service->remarks = $data['remarks'];
                        $opd_service->bank_id = $data['bank_id'];
                        $opd_service->cheque_date = $data['cheque_date'];
                        $opd_service->check_number = $data['check_number'];
                        $opd_service->online_payment_type_id = $data['online_payment_type_id'];
                        $opd_service->online_card_number = $data['online_card_number'];
                        $opd_service->online_bank_id = $data['online_bank_id'];
                        $opd_service->online_reference_no = $data['online_reference_no'];
                        $opd_service->discount_source = 'opd_service';
                        $opd_service->service_type = $patientQry->patient_type;
                        $opd_service->center_code = Auth()->User()->center_code;
                        $opd_service->created_by_id = Auth()->User()->id;
                        $opd_service->created_by_name = Auth()->User()->name;
                        $opd_service->timestamp = $hospital_bill_no;
                        ########## if opd consultation paid amount is less then 0 then make receipt no
                        if($data['paid_amount']>0)
                        {
                            update_hospital_receipt_no();
                        }
                        ########## update hospital receipt no & bill no
                        update_hospital_bill_no();
                        ##########  if patient is internal
                        $discountApplySuccessfully=0;   // if discount direct or external patient
                        if($patientQry->patient_type=='internal')
                        {
                        ##########  share discount if discount is available
                            if($data['opd_discount_type']=='percent' || $data['opd_discount_type']=='fixed')
                            {
                                $discount_flag=0;
                                $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'OPD'])->first();
                                ##########  update opd service discount
                                if($discount_status->permission=='direct')
                                {
                                    $discount_flag=1;
                                    $discountApplySuccessfully=1;
                                    $opd_service->discount_status = 2;
                                    $opd_service->discount_percent = $data['opd_discount_type'];
                                    $opd_service->discount_amount = $data['opd_discount_type_amt'];
                                    $opd_service->net_discount_amount = round($net_service_discount);
                                    // $opd_service->discount_amt = $net_service_discount;
                                    $opd_service->discount_by_user_id = Auth()->User()->id;
                                    $opd_service->discount_by_user_name = Auth()->User()->name;
                                    $opd_service->discount_remarks = "Direct Discount Applied";
                                    $opd_service->discount_date = time();
                                    $opd_service->approval_date = time();
                                    ########## variable for modify discount status
                                    $dist_status = 2;
                                    $approval_status = 1;
                                    $msg = 'Discount Apply successfully.';
                                
                                    ##########  after complete discount insert discount approval
                                    $discount_receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals'); 
                                    $qr_code_name = $this->qr_code_name;
                                    $qrcode=$qr_code_name.'.png';
                                    $qr_code_path = 'hospital_discount';
                                    for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                                    $db = new Hospital_discount_approval;
                                    $db->receipt_no = $hospital_bill_no;
                                    $db->uhid = $uhid;
                                    $db->opid_ipid = $opid;
                                    $db->qr_code = $qrcode;
                                    $db->service_type = $this->order_mode;
                                    $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                    $db->total_discount_amt = round($net_service_discount);
                                    $db->remark = $msg;
                                    $db->center_code = Auth()->User()->center_code;
                                    $db->created_by_id = Auth()->User()->id;
                                    $db->created_by_name = Auth()->User()->name;
                                    $db->timestamp = time();
                                    $db->status = $approval_status;
                                    $db->save();
                                    
                                    ##########  insert data in admin discount approvals table
                                    $ins = new Admin_discount_approval;
                                    $ins->dis_approval_rec_no = $order_receipt_no;
                                    $ins->uhid = $uhid;
                                    $ins->opid_ipid = $opid;
                                    $ins->service_type = $this->order_mode;
                                    $ins->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                    $db->discount_percent = $discount_in_percent;
                                    $ins->total_discount_amt = round($net_service_discount);
                                    $ins->level_one_remark = $msg;
                                    $ins->level_one_status = $approval_status;
                                    $ins->approved_by_id_level_one = Auth()->User()->id;
                                    $ins->approved_by_name_level_one = Auth()->User()->name;
                                    $ins->level_one_center_code = Auth()->User()->center_code;
                                    $ins->level_one_timestamp = time();
                                    $ins->status = $approval_status;
                                    $ins->save();
                                    $Hospital_discount_approval_id = DB::getPDO()->lastInsertId();
                                }
                                if($discount_status->permission=='pending')
                                {
                                    $discount_flag=1;
                                    ##### opd service qry
                                    $opd_service->discount_status = 1;
                                    $opd_service->discount_date = time();
                                    ##########  insert data in admin discount approvals table
                                    $discount_receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals'); 
                                    $qr_code_name = $this->qr_code_name;
                                    $qrcode=$qr_code_name.'.png';
                                    $qr_code_path = 'hospital_discount';
                                    for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                                    $db = new Hospital_discount_approval;
                                    $db->receipt_no = $hospital_bill_no;
                                    $db->uhid = $uhid;
                                    $db->opid_ipid = $opid;
                                    $db->qr_code = $qrcode;
                                    $db->service_type = $this->order_mode;
                                    $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                    $db->discount_percent = $discount_in_percent;
                                    $db->total_discount_amt = round($net_service_discount);
                                    $db->remark = "Discount Request By Service";
                                    $db->center_code = Auth()->User()->center_code;
                                    $db->created_by_id = Auth()->User()->id;
                                    $db->created_by_name = Auth()->User()->name;
                                    $db->timestamp = time();
                                    $db->status = 0;
                                    $db->save();
                                    $Hospital_discount_approval_id = DB::getPDO()->lastInsertId(); 
                                }
                            }
                        }
                        if($patientQry->patient_type=='external')
                        {
                            $opd_service->discount_status = 2;
                            $opd_service->discount_percent = 'percent';
                            $opd_service->discount_amount = 100;
                            $opd_service->net_discount_amount = round($total_amt);
                            // $opd_service->discount_amt = $net_service_discount;
                            $opd_service->discount_by_user_id = Auth()->User()->id;
                            $opd_service->discount_by_user_name = Auth()->User()->name;
                            $opd_service->discount_remarks = "Direct Discount Applied";
                            $opd_service->discount_date = time();
                            $opd_service->approval_date = time();
                            $discountApplySuccessfully=1;
                        }
                        $opd_service->save();
                        $last_ins_id = DB::getPDO()->lastInsertId();
                        ##########  if discount apply successfully then make payment
                        if($discountApplySuccessfully==1)
                        {
                            ########## update opd consultaton
                            $cont_up['paid_amount'] = $consultQry->payable_amt;
                            $cont_up['pending_amount'] = 0;
                            OPD_Consultation::where(['op_id'=>$consultQry->op_id])->update($cont_up);
                            ########## update opd service 
                            $service_up['paid_amt'] = round($total_opd_service_charge);
                            $service_up['balance_amt'] = 0;
                            $service_up['settlement_status'] = 1;
                            OPD_Service::where(['id'=>$last_ins_id])->update($service_up);
                        }
                        ########## if discount are applied then update opd service id hospital_discount_approvals table
                        if($discount_flag==1)
                        {
                            Hospital_discount_approval::where(['id'=>$Hospital_discount_approval_id])->update(['service_id'=>$last_ins_id]);
                        }
                        ##########  delete demo data from demo opd cart table 
                        $get_demo_carts = OPD_cart::where(['service_session_id'=>$service_session_id,'uhid'=>$data['cart_uhid'],'opid'=>$data['cart_opid'],'company_id'=>$data['company_id']])->delete();
                        ########## remove session
                        $request->session()->forget('service_session_id');
                        ########## store opd service data in request sample collection
                        if($link_module_status==1 || $link_module_id==2)
                        {
                            HospitalController::store_request_sample_collections($recpt_no, $request_id, $lab_link_module_id, $lab_link_module_name, $uhid, $opid, $service_type,$patientQry->patient_type);
                        }
                        ##########  insert data in hospital transactions ##########
                        ########## variable for hospital transactions
                        $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                        $order_receipt_no = $recpt_no;
                        $department_id = $data['department_id'];
                        $op_id = $opid;//$data['cart_opid'];
                        $order_mode = 'OPD';
                        $order_type = 'OPD Service';
                        $transacton_type = 'credit';
                        $credit = round($opd_service_paid_amt);
                        $debit = 0;
                        $balance = round($user_hosp_wallet + $opd_service_paid_amt);
                        $payment_mode =$data['payment_mode'];
                        $bank_id = $data['bank_id'];
                        $cheque_date = $data['cheque_date'];
                        $check_number = $data['check_number'];
                        $online_payment_type_id = $data['online_payment_type_id'];
                        $online_card_number = $data['online_card_number'];
                        $online_bank_id = $data['online_bank_id'];
                        $online_reference_no = $data['online_reference_no'];
                        $remarks = $data['remarks'];
                        $hospital_controller = new HospitalController;
                        $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$op_id,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                        if($total_amt == $opd_service_paid_amt)
                        {
                            ##########  credit data in opd transactions ##########
                            ########## variable for credit opd transactions
                            $transaction_type = 'credit';
                            $transaction_id = 'TXN'.time().Auth()->User()->id;
                            $reason = 'Credit By Hospital';
                            $credit_amount = round($opd_service_paid_amt);
                            $debit_amount = 0;
                            $remarks = 'Add Amount for OPD Service by hospital.';
                            HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                            $opd_service_fee = $total_amt;
                        }
                        else
                        {
                            if($patientQry->patient_type=='external')
                            {
                                $opd_service_fee = 0;
                            }
                            if($patientQry->patient_type=='internal')
                            {
                                $opd_service_fee = $total_amt - ($data['paid_amount'] + @$net_service_discount);
                            }
                            
                        }
                        ##########  debit data in opd transactions ##########
                        ########## variable for debit opd transactions
                        $transaction_type = 'debit';
                        $reason = 'Service Charge';
                        $credit_amount = 0;
                        $debit_amount = round($opd_service_fee);
                        $remarks = $data['remarks'];
                        HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        ########## update user hospital wallet
                        $hospital_controller->user_hospital_balance($payment_mode,$new_transaction_type="credit", round($opd_service_paid_amt));
                        $other_url = 'opd_service_print/'.$last_ins_id;
                        return $response = [
                            'status' => 200,
                            'msg'=> 'OPD Service Book Successfully.',
                            'id'=>$last_ins_id,
                            'other_url'=>$other_url
                        ];
                    }
                    else
                    {
                        return $response = [
                            'status' => 202,
                            'msg'=> 'Invalid Paid Amount or Discount Amount.',
                        ];
                    }
                }
                else
                {
                    
                    return $response = [
                        'status' => 201,
                        'msg'=> 'No Item Added yet.',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect()->back()->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with(['error'=>$transaction_qry['msg']]);
            }
        }
    }
    function new_store_opd_services(Request $request)
    {
        if($data = $request->all())
        {
            $request->validate([
                'cart_uhid'  => 'required',
                'cart_opid'  => 'required',
                'paid_amount'  => 'required | integer',
                'payment_mode'  => 'required',
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $data,$response) {
                $uhid = $data['cart_uhid'];
                $req_id = $data['cart_opid'];
                $service_session_id = $request->session()->get('service_session_id');
                ##########   get patient row
                $patientQry = get_patient_by_patient_code($data['cart_uhid']);
                ##########   get opd consultation row
                $consultQry = get_opd_consultation_row_by_opid($data['cart_opid']);
                ##########  get opd consultation compnay details
                $consult_company = get_company_by_id($consultQry->company_id);
                ##########  get opd cart results
                $get_demo_carts = OPD_cart::where(['service_session_id'=>$service_session_id,'uhid'=>$data['cart_uhid'],'opid'=>$data['cart_opid'],'company_id'=>$data['company_id']])->get();
                ###########  check patient type is external or internal for paid amount
                if($patientQry->patient_type=='external')
                {
                    $data['paid_amount'] = 0;
                }
                if($patientQry->patient_type=='internal')
                {
                    $data['paid_amount'] = $data['paid_amount'];
                }
                if(count($get_demo_carts)>0)
                {
                    
                    $cart_array = $get_demo_carts->toArray(); 
                    $total_amt =  round(array_sum(array_column($cart_array, 'opd_service_charge')));
                    // calcuate discount amount
                    if(@$data['opd_discount_type']=='percent')
                    {
                        $net_service_discount = ($total_amt * $data['opd_discount_type_amt'])/100;                              
                        $discount_in_percent = $data['opd_discount_type_amt'];
                    }
                    if(@$data['opd_discount_type']=='fixed')
                    {
                        $net_service_discount = $data['opd_discount_type_amt'];
                        $discount_in_percent = ($data['opd_discount_type_amt']/$total_amt)*100;                    
                    }
                    if(((($total_amt - $data['paid_amount'] - $net_service_discount)==0) && $consult_company->opd_service_discount=='false') || (($net_service_discount >= 0) && $consult_company->opd_service_discount=='true') || $patientQry->patient_type=='external')
                    // if(true)
                    {
                        if($data['patient_type']=='walk_in_patient')
                        {
                            $opid = $data['cart_opid'];//get_patient_current_opid('WPID', 'opd_consultations');
                            $opd_qry = OPD_Consultation::select('id','op_id')->where(['op_id'=>$opid])->first();
                            if($opd_qry == true)
                            {
                                return $response = [
                                    'status' => 201,
                                    'msg'=> 'Invalid walking Patient.',
                                ];
                                die();
                            }
                            // genrate qr code for opd consultation
                            $qr_code_name = time().mt_rand(00,99);
                            $qrcode=$qr_code_name.'.png';
                            $path= website_setting()->assets.'/qr_code/opd_consultation/'.$qr_code_name.'.png';
                            QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                            // insert data for opd consultation
                            
                            $db = new OPD_Consultation;
                            $db->bill_no = get_today_order_id('CACCS', 'opd_consultations');
                            $db->receipt_no = get_today_order_id('OPDRCPT', 'opd_consultations');
                            $db->appointment_number = get_today_order_id('OPD/CONST', 'opd_consultations');
                            $db->member_code = $data['cart_uhid'];
                            $db->op_id = $opid;
                            $db->qr_code = $qrcode;
                            $db->first_name = $patientQry->first_name;
                            $db->middle_name = $patientQry->middle_name;
                            $db->last_name = $patientQry->last_name;
                            $db->email = $patientQry->email;
                            $db->mobile = $patientQry->mobile;
                            $db->gender = $patientQry->gender_id;
                            $db->age = $patientQry->age;
                            $db->local_address = $patientQry->local_address;
                            $db->area = $patientQry->area;
                            $db->pin_code = $patientQry->pin_code;
                            $db->company_id = $patientQry->scheme_id;
                            $db->ref_letter_no = $patientQry->ref_letter_no;
                            $db->id_card_no = $patientQry->id_card_no;
                            $db->department_id = $data['walk_in_department_id'];
                            $db->doctor_id = $data['walk_in_doctor_code'];
                            $db->outside_doctor = $data['outsider_doctor'];
                            $db->doctor_unit_id = $patientQry->patient_type;
                            $db->referred_by_id = $data['referred_by_master_id'];
                            $db->opd_wallet_balance = 0;
                            $db->consultation_type = $patientQry->patient_type;
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->timestamp = time();
                            $db->save();
                        }
                        else
                        {
                            $opid = $data['cart_opid'];
                        }
                        if($data['paid_amount']>0)
                        {
                            $recpt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                        }
                        else
                        {
                            $recpt_no = get_today_order_id('OPD/REC/NO', 'opd_services');
                        }
                        $hospital_bill_no = global_hospital_bill_no(); 
                        $request_id = get_today_order_id('REQ', 'request_sample_collections');
                        $i = 0;
                        $link_module_status = 0;
                        $lab_module_flag = 0;
                        $diagnostic_module_flag = 0;
                        $link_module_id='';
                        $link_module_name='';
                        $service_type = 'OPD';
                        $total_scheme_discount = 0;
                        $opd_service_cart_order_id = array();
                        
                        
                        $total_opd_service_charge = 0;
                        foreach($get_demo_carts as $get_demo_cart)
                        {
                            $cart_request_id = $request_id.'/'.$i++;
                            $doctoryQry = get_member_by_code($get_demo_cart->doctor_code);
                            ##########  variable for insert data in opd service cart.
                            $link_module_id = get_service_head($get_demo_cart->service_head_id)->link_services;
                            $link_module_name = @get_link_modules_by_id($link_module_id)->name;
                            // $total_amt += $get_demo_cart->opd_service_charge;
                            $total_scheme_discount += $get_demo_cart->service_charge - $get_demo_cart->opd_service_charge;
                            $cart_order_id = time().Auth()->User()->id.$i++;
                            array_push($opd_service_cart_order_id, $cart_order_id);
                            if($link_module_id !='' && $link_module_name!='')
                            {
                                $link_module_status = 1;
                                // if link module is lab 
                                if($link_module_id==1)
                                {
                                    $lab_module_flag = 1;
                                    $lab_link_module_id = $link_module_id;
                                    $lab_link_module_name = $link_module_name;
                        
                                }
                                // if link module is diagnostic
                                if($link_module_id==2)
                                {
                                    $diagnostic_module_flag = 1;
                                    $diagnostic_link_module_id = $link_module_id;
                                    $diagnostic_link_module_name = $link_module_name;
                                }
                            }
                            ########## insert data in opd service cart.
                            $db = new OPD_Service_cart;
                            $db->receipt_no = $recpt_no;
                            $db->request_id = $cart_request_id;
                            $db->order_id = $cart_order_id;
                            $db->link_module_id = $link_module_id;
                            $db->link_module_name = $link_module_name;
                            $db->uhid = $get_demo_cart->uhid;
                            $db->opid = $get_demo_cart->opid;
                            $db->company_id = $get_demo_cart->company_id;
                            $db->billing_head_id = $get_demo_cart->billing_head_id;
                            $db->service_head_id = $get_demo_cart->service_head_id;
                            $db->service_master_id = get_service_master($get_demo_cart->service_master_id)->sm_code;
                            $db->doctor_code = $get_demo_cart->doctor_code;
                            $db->qunatity = $get_demo_cart->qunatity;
                            $db->service_charge = round($get_demo_cart->service_charge);
                            $db->scheme_discount = round($get_demo_cart->service_charge - $get_demo_cart->opd_service_charge);
                            $db->opd_service_charge = round($get_demo_cart->opd_service_charge);
                            $db->service_type = $patientQry->patient_type;
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->timestamp = time();
                            $last_ins_id = DB::getPDO()->lastInsertId();
                            $total_opd_service_charge += round($get_demo_cart->opd_service_charge); 
                            ##########  if patient is internal
                            if($patientQry->patient_type=='internal')
                            {
                                ##########  variable for opd service as per patient is internal
                                $opd_service_paid_amount = round($data['paid_amount']);
                                ##########  share discount if discount is available
                                if($data['opd_discount_type']=='percent' || $data['opd_discount_type']=='fixed')
                                {
                                    $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'OPD'])->first();
                                    if($discount_status->permission=='direct')
                                    {
                                        if($data['opd_discount_type']=='percent')
                                        {
                                            $discount_amt = ($get_demo_cart->opd_service_charge*$data['opd_discount_type_amt'])/100;
                                        }
                                        if($data['opd_discount_type']=='fixed')
                                        {
                                            // $discount_amt = $data['opd_discount_type_amt'];
                                            $discount_percent = ($data['opd_discount_type_amt'] / $total_amt) * 100;
                                            $discount_amt = ($get_demo_cart->opd_service_charge*number_format($discount_percent,2))/100;
                                        }
                                        $db->discount_status = 2;
                                        $db->discount_type = $data['opd_discount_type'];
                                        $db->discount_type_amount = $data['opd_discount_type_amt'];
                                        $db->net_discount_amount = round($discount_amt);
                                        $db->discount_by_user_id = Auth()->User()->id;
                                        $db->discount_by_user_name =Auth()->User()->name;
                                        $db->discount_remarks = 'Direct Discount Applied.';
                                        $db->discount_date = time();
                                    }
                                }
                            }
                            ##########  if patient is external make discount 100 percent
                            if($patientQry->patient_type=='external')
                            {
                                ##########  variable for opd service as per patient is external
                                $opd_service_paid_amount = 0;
                                $db->discount_status = 2;
                                $db->discount_type = 'percent';
                                $db->discount_type_amount = 100;
                                $db->net_discount_amount = round($get_demo_cart->opd_service_charge);
                                $db->discount_by_user_id = Auth()->User()->id;
                                $db->discount_by_user_name =Auth()->User()->name;
                                $db->discount_remarks = 'Direct Discount Applied.';
                                $db->discount_date = time();
                            }
                            $db->save();
                            if($patientQry->patient_type=='external')
                            {
                                if($link_module_status==1)
                                {
                                    //  if link $link_module_id == 1 insert data in lab reporting.
                                    if($link_module_id==1)
                                    {
                                        $labData['recpt_no'] = $recpt_no;
                                        $labData['request_id'] = $request_id;
                                        $labData['service_type'] = 'OPD';
                                        $labData['uhid'] = $get_demo_cart->uhid;
                                        $labData['ipid_opid'] = $get_demo_cart->opid;
                                        $labData['patient_name'] = $patientQry->first_name.' '.$patientQry->middle_name.' '.$patientQry->last_name;
                                        $labData['patient_age'] = $patientQry->age;
                                        $labData['patient_gender'] = $patientQry->gender_id;
                                        $labData['doctor_code'] = $get_demo_cart->doctor_code;
                                        $labData['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                                        $labData['department_id'] = $consultQry->department_id;
                                        $labData['department_name'] = get_hospital_sub_department_by_id($consultQry->department_id)->name;
                                        $labData['unit_id'] = $consultQry->doctor_unit_id;
                                        $labData['unit_name'] = get_doctor_unit_by_id($consultQry->doctor_unit_id)->unit_name;
                                        $labData['company_id'] = $consultQry->company_id;
                                        $labData['company_name'] = get_company_by_id($consultQry->company_id)->credit_compay;
                                        $labData['ward_id'] = 14;
                                        $labData['ward_name'] = 'OPD';
                                        $labData['patient_type'] = $patientQry->patient_type;
                                        ##########  data for disgnostic reporting table
                                        $labData['cart_order_id'] = $cart_order_id;
                                        $labData['service_head_id'] = $get_demo_cart->service_head_id;
                                        $labData['service_id'] = get_service_master($get_demo_cart->service_master_id)->sm_code;
                                        $labData['service_name'] = get_service_master($get_demo_cart->service_master_id)->service_name;
                                        
                                        HospitalController::storeLabDataforExternalPatient($labData);
                                    }
                                    //  if link $link_module_id == 2 insert data in diagnostic reporting.
                                    if($link_module_id==2)
                                    {
                                        ########## data for diagnostic reporting table
                                        $disanostic_data['receipt_no'] = $recpt_no;
                                        $disanostic_data['request_id'] = $request_id;
                                        $disanostic_data['service_type'] = 'OPD';
                                        $disanostic_data['uhid'] = $get_demo_cart->uhid;
                                        $disanostic_data['ipid_opid'] = $get_demo_cart->opid;
                                        $disanostic_data['patient_name'] = $patientQry->first_name.' '.$patientQry->middle_name.' '.$patientQry->last_name;
                                        $disanostic_data['doctor_code'] = $get_demo_cart->doctor_code;
                                        $disanostic_data['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                                        $disanostic_data['department_id'] = $consultQry->department_id;
                                        $disanostic_data['department_name'] = get_hospital_sub_department_by_id($consultQry->department_id)->name;
                                        $disanostic_data['company_id'] = $consultQry->company_id;
                                        $disanostic_data['company_name'] = get_company_by_id($consultQry->company_id)->credit_compay;
                                        $disanostic_data['ward_id'] = 14;
                                        $disanostic_data['ward_name'] = 'OPD';
                                        $disanostic_data['patient_type'] = $patientQry->patient_type;
                                        ##########  data for disgnostic reporting table
    
                                        $disanostic_data['cart_request_id'] = $cart_request_id;
                                        $disanostic_data['service_head_id'] = $get_demo_cart->service_head_id;
                                        $disanostic_data['service_id'] = get_service_master($get_demo_cart->service_master_id)->sm_code;
                                        $disanostic_data['service_name'] = get_service_master($get_demo_cart->service_master_id)->service_name;
                                        
                                        HospitalController::storeDianosticDataforExternalPatient($disanostic_data);
                                    }
    
                                    //  if link $link_module_id == 5 insert data in OT reporting.
                                }
                            }
                            ##########  insert data in hospital service transaction
                            
                            $dataHST['patient_mode'] = $this->order_mode;
                            $dataHST['transaction_for'] = 'OPD Service';
                            $dataHST['transaction_for_type'] ='';
                            $dataHST['transaction_for_id'] = $db->id;
                            $dataHST['transaction_for_no'] = $cart_order_id;
                            $dataHST['uhid_wpid'] = $get_demo_cart->uhid;
                            $dataHST['ipid_opid'] = $get_demo_cart->opid;
                            $dataHST['title_id'] = $patientQry->title;
                            $dataHST['title_name'] = $patientQry->title;
                            $dataHST['first_name'] = $patientQry->first_name;
                            $dataHST['middle_name'] = $patientQry->middle_name;
                            $dataHST['last_name'] = $patientQry->last_name;
                            $dataHST['dob'] = $patientQry->dob;
                            $dataHST['days'] = $patientQry->days;
                            $dataHST['month'] = $patientQry->months;
                            $dataHST['year'] = $patientQry->years;
                            $dataHST['age'] = $patientQry->age;
                            $dataHST['email_id'] = $patientQry->email;
                            $dataHST['gender_id'] = $patientQry->gender_id;
                            $dataHST['gender_name'] = get_gender_by_id($patientQry->gender_id)->name;
                            $dataHST['marital_id'] = $patientQry->marital_id;
                            $dataHST['marital_name'] = get_maritals_by_id($patientQry->marital_id)->name;
                            $dataHST['occupation'] = $patientQry->occupation;
                            $dataHST['mobile_no'] = $patientQry->mobile;
                            $dataHST['company_id'] = $consultQry->company_id;
                            $dataHST['company_name'] = get_company_by_id($consultQry->company_id)->credit_compay;
                            
                            $dataHST['department_id'] = $consultQry->department_id;
                            $dataHST['department_name'] = get_hospital_sub_department_by_id($consultQry->department_id)->name;
                            $dataHST['doctor_code'] = $get_demo_cart->doctor_code;
                            $dataHST['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                            $dataHST['doctor_unit_id'] = $consultQry->doctor_unit_id;
                            $dataHST['doctor_unit_name'] = get_doctor_unit_by_id($consultQry->doctor_unit_id)->unit_name;
                            $dataHST['ward_id'] = 14;
                            $dataHST['ward_name'] = 'OPD';
                            $dataHST['bed_id'] = get_ipd_consultations_by_id($get_demo_cart->ipid)->bed_id;
                            $dataHST['bed_name'] = get_ipd_consultations_by_id($get_demo_cart->ipid)->bed_name;
                                $dataHST['chief_complain_id_or_provisnal_diagnostic_id'] = $consultQry->chief_complain_id;
                            $dataHST['chief_complain_id_or_provisnal_diagnostic_name'] = get_chief_complain_by_id($consultQry->chief_complain_id)->name;
                            $dataHST['remkars'] = ucfirst(@$post_data['remarks']);
                            $dataHST['guardian_for_id'] = $patientQry->guardian_of;
                            $dataHST['guardian_for_name'] = $patientQry->guardian_of;
                            $dataHST['guardian_name'] = $patientQry->guardian_name;
                            $dataHST['blood_group_id'] = $patientQry->blood_group_id;
                            $dataHST['blood_group_name'] = get_blood_group_id($patientQry->blood_group_id)->name;
                            $dataHST['religion_id'] = $patientQry->religion_id;
                            $dataHST['religion_name'] = get_religions_by_id($patientQry->religion_id)->name;
                            $dataHST['address'] = $patientQry->local_address;
                            $dataHST['country_id'] = $patientQry->country_id;
                            $dataHST['country_name'] = get_country_by_id($patientQry->country_id)->name;
                            $dataHST['state_id'] = $patientQry->state_id;
                            $dataHST['state_name'] = get_state_by_id($patientQry->state_id)->name;
                            $dataHST['city_id'] = $patientQry->city_id;
                            $dataHST['city_name'] = get_city_by_id(@$patientQry->city_id)->name;
                            $dataHST['area_id'] = $patientQry->area;
                            $dataHST['area_name'] = get_area_with_pin_code_by_id($patientQry->area)->area_name;
                            $dataHST['pin_code'] = $patientQry->pin_code;
                            $dataHST['pan_no'] = $patientQry->pan_no;
                            $dataHST['id_type_id'] = $patientQry->id_type;
                            $dataHST['id_type_name'] = get_id_type_by_id($patientQry->id_type)->name;
                            $dataHST['id_type_no'] = $patientQry->id_number;
                            $dataHST['billing_head_id'] = $get_demo_cart->billing_head_id;
                            $dataHST['billing_head_name'] = get_billing_head($get_demo_cart->billing_head_id)->name;
                            $dataHST['service_head_id'] = $get_demo_cart->service_head_id;
                            $dataHST['service_head_name'] = get_service_head($get_demo_cart->service_head_id)->name;
                            $dataHST['service_master_code'] = get_service_master($get_demo_cart->service_master_id)->sm_code;
                            $dataHST['service_master_name'] = get_service_master($get_demo_cart->service_master_id)->service_name;
                            $dataHST['ward_master_id'] = $get_demo_cart->ward_master_id;
                            $dataHST['ward_master_name'] = get_ward_master_by_id($get_demo_cart->ward_master_id)->name;
                            $dataHST['qunatity'] = $get_demo_cart->qunatity;
                            $dataHST['discount_percent'] = $cart_service_discount_type_amount;
                            $dataHST['discount_amount'] = round($cart_service_discount_amount);
                            $dataHST['service_charge'] = round($get_demo_cart->service_charge);
                            $dataHST['ipd_opd_service_charge'] = round($get_demo_cart->opd_service_charge);
                            $dataHST['patient_type'] = $patientQry->patient_type;
                            $this->hospital_controller->store_data_in_hospital_service_transactions($dataHST);
    
                            ########## share distribution for doctor & referral member  ##########
                            ##########  variable for doctor & referral share distribution
                            if($patientQry->patient_type=='internal')
                            {
                                $doctor_code = $get_demo_cart->doctor_code;
                                $order_mode = 'OPD';
                                $order_type = 'OPD Service Comission';
                                $transacton_type = 'credit';
                                ##########  doctor share distribution
                                $get_doctor_service_master_shares = DB::table('doctor_service_master_shares')->where(['doctor_code'=>$get_demo_cart->doctor_code,'billing_head_id'=>$get_demo_cart->billing_head_id,'service_head_id'=>$get_demo_cart->service_head_id,'service_master_id'=>$get_demo_cart->service_master_id])->first();
                                if(@$get_doctor_service_master_shares->discount_type==null)
                                {
                                    $doctor_commission = 0;
                                }
                                else
                                {
                                    if(@$get_doctor_service_master_shares->discount_type=='percent')
                                    {
                                        $doctor_commission = (@$get_demo_cart->opd_service_charge * @$get_doctor_service_master_shares->discount_amt)/100;
                                    }
                                    if(@$get_doctor_service_master_shares->discount_type=='fixed')
                                    {
                                        $doctor_commission = @$get_demo_cart->opd_service_charge - @$get_doctor_service_master_shares->discount_amt;
                                    }
                                }
                                $doctor_credit = round($doctor_commission);
                                $doctor_debit = 0;
                                $doctor_remarks = 'Add Balance in doctor account';
                                HospitalController::store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks);
                                ##########  referal share distribution
                                if($data['referred_by_master_id']!=null && $data['referred_by_master_code'] !=null)
                                {
                                    $get_referral_service_master_shares = DB::table('referral_service_master_shares')->where(['referral_member_code'=>$data['referred_by_master_code'],'billing_head_id'=>$get_demo_cart->billing_head_id,'service_head_id'=>$get_demo_cart->service_head_id,'service_master_id'=>$get_demo_cart->service_master_id])->first();
                                    if(@$get_referral_service_master_shares->discount_type==null)
                                    {
                                        $referral_commission = 0;
                                    }
                                    else
                                    {
                                        if(@$get_referral_service_master_shares->discount_type=='percent')
                                        {
                                            $referral_commission = ($get_demo_cart->opd_service_charge * @$get_referral_service_master_shares->discount_amt)/100;
                                        }
                                        if(@$get_referral_service_master_shares->discount_type=='fixed')
                                        {
                                            $referral_commission = $get_demo_cart->opd_service_charge - @$get_referral_service_master_shares->discount_amt;
                                        }
                                    }
                                    $referral_code = $data['referred_by_master_code'];
                                    $referral_credit = round($referral_commission);
                                    $referral_debit = 0;
                                    $referral_remarks = 'Add Balance in referral account';
                                    HospitalController::store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks);
                                }
                            }
                        }
                        $opd_balance_amount = 0;
                        if($patientQry->patient_type=='internal')
                        {
                            $opd_balance_amount = $total_opd_service_charge - $data['paid_amount'];                    
                            $opd_service_paid_amt = $data['paid_amount'];
                        }
                        if($patientQry->patient_type=='external')
                        {
                            $opd_balance_amount = 0;
                            $opd_service_paid_amt = $total_opd_service_charge;
                        }
                        // make qr code for opd service
                        $qr_code_name = time().mt_rand(00,99);
                        $qrcode=$qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/opd_services/'.$qr_code_name.'.png';
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();
                        // insert opd service data 
                        $opd_service = new OPD_Service;
                        $opd_service->receipt_no = $recpt_no;
                        $opd_service->request_id = $request_id;
                        $opd_service->qr_code = $qrcode;
                        $opd_service->uhid = $data['cart_uhid'];
                        $opd_service->opid = $data['cart_opid'];
                        $opd_service->company_id = $data['company_id'];
                        $opd_service->total_amt = round($total_amt);
                        $opd_service->scheme_discount_amt = round(@$total_scheme_discount);
                        $opd_service->total_charge = round($total_opd_service_charge);
                        $opd_service->paid_amt = round($opd_service_paid_amount);
                        $opd_service->balance_amt = round($opd_balance_amount);
                        $opd_service->payment_mode = $data['payment_mode'];
                        $opd_service->remarks = $data['remarks'];
                        $opd_service->bank_id = $data['bank_id'];
                        $opd_service->cheque_date = $data['cheque_date'];
                        $opd_service->check_number = $data['check_number'];
                        $opd_service->online_payment_type_id = $data['online_payment_type_id'];
                        $opd_service->online_card_number = $data['online_card_number'];
                        $opd_service->online_bank_id = $data['online_bank_id'];
                        $opd_service->online_reference_no = $data['online_reference_no'];
                        $opd_service->discount_source = 'opd_service';
                        $opd_service->service_type = $patientQry->patient_type;
                        $opd_service->center_code = Auth()->User()->center_code;
                        $opd_service->created_by_id = Auth()->User()->id;
                        $opd_service->created_by_name = Auth()->User()->name;
                        $opd_service->timestamp = $hospital_bill_no;
                        ########## if opd consultation paid amount is less then 0 then make receipt no
                        if($data['paid_amount']>0)
                        {
                            update_hospital_receipt_no();
                        }
                        ########## update hospital receipt no & bill no
                        update_hospital_bill_no();
                        ##########  if patient is internal
                        if($patientQry->patient_type=='internal')
                        {
                        ##########  share discount if discount is available
                            if($data['opd_discount_type']=='percent' || $data['opd_discount_type']=='fixed')
                            {
                                $discount_flag=0;
                                $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'OPD'])->first();
                                ##########  update opd service discount
                                if($discount_status->permission=='direct')
                                {
                                    $discount_flag=1;
                                    $opd_service->discount_status = 2;
                                    $opd_service->discount_percent = $data['opd_discount_type'];
                                    $opd_service->discount_amount = $data['opd_discount_type_amt'];
                                    $opd_service->net_discount_amount = round($net_service_discount);
                                    // $opd_service->discount_amt = $net_service_discount;
                                    $opd_service->discount_by_user_id = Auth()->User()->id;
                                    $opd_service->discount_by_user_name = Auth()->User()->name;
                                    $opd_service->discount_remarks = "Direct Discount Applied";
                                    $opd_service->discount_date = time();
                                    $opd_service->approval_date = time();
                                    ########## variable for modify discount status
                                    $dist_status = 2;
                                    $approval_status = 1;
                                    $msg = 'Discount Apply successfully.';
                                
                                    ##########  after complete discount insert discount approval
                                    $discount_receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals'); 
                                    $qr_code_name = $this->qr_code_name;
                                    $qrcode=$qr_code_name.'.png';
                                    $qr_code_path = 'hospital_discount';
                                    for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                                    $db = new Hospital_discount_approval;
                                    $db->receipt_no = $hospital_bill_no;
                                    $db->uhid = $uhid;
                                    $db->opid_ipid = $opid;
                                    $db->qr_code = $qrcode;
                                    $db->service_type = $this->order_mode;
                                    $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                    $db->total_discount_amt = round($net_service_discount);
                                    $db->remark = $msg;
                                    $db->center_code = Auth()->User()->center_code;
                                    $db->created_by_id = Auth()->User()->id;
                                    $db->created_by_name = Auth()->User()->name;
                                    $db->timestamp = time();
                                    $db->status = $approval_status;
                                    $db->save();
                                    
                                    ##########  insert data in admin discount approvals table
                                    $ins = new Admin_discount_approval;
                                    $ins->dis_approval_rec_no = $order_receipt_no;
                                    $ins->uhid = $uhid;
                                    $ins->opid_ipid = $opid;
                                    $ins->service_type = $this->order_mode;
                                    $ins->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                    $db->discount_percent = $discount_in_percent;
                                    $ins->total_discount_amt = round($net_service_discount);
                                    $ins->level_one_remark = $msg;
                                    $ins->level_one_status = $approval_status;
                                    $ins->approved_by_id_level_one = Auth()->User()->id;
                                    $ins->approved_by_name_level_one = Auth()->User()->name;
                                    $ins->level_one_center_code = Auth()->User()->center_code;
                                    $ins->level_one_timestamp = time();
                                    $ins->status = $approval_status;
                                    $ins->save();
                                    $Hospital_discount_approval_id = DB::getPDO()->lastInsertId();
                                }
                                if($discount_status->permission=='pending')
                                {
                                    $discount_flag=1;
                                    ##### opd service qry
                                    $opd_service->discount_status = 1;
                                    $opd_service->discount_date = time();
                                    ##########  insert data in admin discount approvals table
                                    $discount_receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals'); 
                                    $qr_code_name = $this->qr_code_name;
                                    $qrcode=$qr_code_name.'.png';
                                    $qr_code_path = 'hospital_discount';
                                    for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                                    $db = new Hospital_discount_approval;
                                    $db->receipt_no = $hospital_bill_no;
                                    $db->uhid = $uhid;
                                    $db->opid_ipid = $opid;
                                    $db->qr_code = $qrcode;
                                    $db->service_type = $this->order_mode;
                                    $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                    $db->discount_percent = $discount_in_percent;
                                    $db->total_discount_amt = round($net_service_discount);
                                    $db->remark = "Discount Request By Service";
                                    $db->center_code = Auth()->User()->center_code;
                                    $db->created_by_id = Auth()->User()->id;
                                    $db->created_by_name = Auth()->User()->name;
                                    $db->timestamp = time();
                                    $db->status = 0;
                                    $db->save();
                                    $Hospital_discount_approval_id = DB::getPDO()->lastInsertId();
                                }
                            }
                        }
                        if($patientQry->patient_type=='external')
                        {
                            $opd_service->discount_status = 2;
                            $opd_service->discount_percent = 'percent';
                            $opd_service->discount_amount = 100;
                            $opd_service->net_discount_amount = round($total_amt);
                            // $opd_service->discount_amt = $net_service_discount;
                            $opd_service->discount_by_user_id = Auth()->User()->id;
                            $opd_service->discount_by_user_name = Auth()->User()->name;
                            $opd_service->discount_remarks = "Direct Discount Applied";
                            $opd_service->discount_date = time();
                            $opd_service->approval_date = time();
                        }
                        $opd_service->save();
                        $last_ins_id = DB::getPDO()->lastInsertId();
                        ########## if discount are applied then update opd service id hospital_discount_approvals table
                        if($discount_flag==1)
                        {
                            Hospital_discount_approval::where(['id'=>$Hospital_discount_approval_id])->update(['service_id'=>$last_ins_id]);
                        }
                        ##########  delete demo data from demo opd cart table 
                        $get_demo_carts = OPD_cart::where(['service_session_id'=>$service_session_id,'uhid'=>$data['cart_uhid'],'opid'=>$data['cart_opid'],'company_id'=>$data['company_id']])->delete();
                        ########## remove session
                        $request->session()->forget('service_session_id');
                        ########## store opd service data in request sample collection
                        if($link_module_status==1)
                        {
                            HospitalController::store_request_sample_collections($recpt_no, $request_id, $lab_link_module_id, $lab_link_module_name, $uhid, $req_id, $service_type,$patientQry->patient_type);
                            
                        }
                        ##########  insert data in hospital transactions ##########
                        ########## variable for hospital transactions
                        $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                        $order_receipt_no = $recpt_no;
                        $department_id = $data['department_id'];
                        $op_id = $data['cart_opid'];
                        $order_mode = 'OPD';
                        $order_type = 'OPD Service';
                        $transacton_type = 'credit';
                        $credit = round($opd_service_paid_amt);
                        $debit = 0;
                        $balance = round($user_hosp_wallet + $opd_service_paid_amt);
                        $payment_mode =$data['payment_mode'];
                        $bank_id = $data['bank_id'];
                        $cheque_date = $data['cheque_date'];
                        $check_number = $data['check_number'];
                        $online_payment_type_id = $data['online_payment_type_id'];
                        $online_card_number = $data['online_card_number'];
                        $online_bank_id = $data['online_bank_id'];
                        $online_reference_no = $data['online_reference_no'];
                        $remarks = $data['remarks'];
                        $hospital_controller = new HospitalController;
                        $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$op_id,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                        if($total_amt == $opd_service_paid_amt)
                        {
                            ##########  credit data in opd transactions ##########
                            ########## variable for credit opd transactions
                            $transaction_type = 'credit';
                            $transaction_id = 'TXN'.time().Auth()->User()->id;
                            $reason = 'Credit By Hospital';
                            $credit_amount = round($opd_service_paid_amt);
                            $debit_amount = 0;
                            $remarks = 'Add Amount for OPD Service by hospital.';
                            HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                            $opd_service_fee = $total_amt;
                        }
                        else
                        {
                            if($patientQry->patient_type=='external')
                            {
                                $opd_service_fee = 0;
                            }
                            if($patientQry->patient_type=='internal')
                            {
                                $opd_service_fee = $total_amt - ($data['paid_amount'] + @$net_service_discount);
                            }
                            
                        }
                        ##########  debit data in opd transactions ##########
                        ########## variable for debit opd transactions
                        $transaction_type = 'debit';
                        $reason = 'Service Charge';
                        $credit_amount = 0;
                        $debit_amount = round($opd_service_fee);
                        $remarks = $data['remarks'];
                        HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        ########## update user hospital wallet
                        $hospital_controller->user_hospital_balance($payment_mode,$new_transaction_type="credit", round($opd_service_paid_amt));
                        $other_url = 'opd_service_print/'.$last_ins_id;
                        return $response = [
                            'status' => 200,
                            'msg'=> 'OPD Service Book Successfully.',
                            'id'=>$last_ins_id,
                            'other_url'=>$other_url
                        ];
                    }
                    else
                    {
                        return $response = [
                            'status' => 202,
                            'msg'=> 'Invalid Paid Amount or Discount Amount.',
                        ];
                    }
                }
                else
                {
                    
                    return $response = [
                        'status' => 201,
                        'msg'=> 'No Item Added yet.',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect()->back()->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with(['error'=>$transaction_qry['msg']]);
            }
        }
    }
    function opd_service_discount(Request $request)
    {
        if($post_data = $request->post())
        {
            $totalServiceRow = $post_data['opd_service_row'];
            if($totalServiceRow>0)
            {
                for($i=0; count($totalServiceRow)>$i; $i++)
                {
                    $serviceRow = OPD_Service::where(['id'=>$post_data['opd_service_row'][$i],'discount_status'=>0])->first();
                    if($serviceRow==true)
                    {
                        $opid = $post_data['opid'];
                        $uhid = $post_data['uhid'];
                        $paidAmt = $serviceRow->paid_amt;
                        $serviceCost = $serviceRow->total_charge;
                        $post_data["discountPercent_$serviceRow->id"];
                        $discountAmt = ($serviceCost * $post_data["discountPercent_$serviceRow->id"])/100;
                        $paidAmountWithDiscountAmt = $paidAmt + $discountAmt;
                        if($paidAmountWithDiscountAmt <= $serviceCost)
                        {
                            ##########  after complete discount insert discount approval 
                            $qr_code_name = $this->qr_code_name;
                            $qrcode=$qr_code_name.'.png';
                            $qr_code_path = 'hospital_discount';
                            for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                            $db = new Hospital_discount_approval;
                            $db->receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals');
                            $db->uhid = $uhid;
                            $db->opid_ipid = $opid;
                            $db->qr_code = $qrcode;
                            $db->service_type = $this->order_mode;
                            $db->service_id = $serviceRow->id;
                            $db->cart_service_order_id = '';
                            $db->discount_percent = $post_data["discountPercent_$serviceRow->id"];
                            $db->total_discount_amt = round($discountAmt);
                            $db->remark = $post_data['remarks'];
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->timestamp = time();
                            $db->save();
                            OPD_Service::where(['id'=>$post_data['opd_service_row'][$i],'discount_status'=>0])->update(['discount_status'=>1,'discount_date'=>time(),'discount_source'=>'opd_payment']);
                        }
                    }
                }
                return redirect()->back()->with('success','Discount Go for Apprroval.');
            }
            else
            {
                return redirect()->back()->with('error','Service Not selected.');
            }
        }
    }
    function store_opd_package_services(Request $request)
    {
        $postData = $request->post();
        $request->validate([
            'cart_uhid'  => 'required',
            'cart_opid'  => 'required',
            'package_group_id'  => 'required',
            'remarks'  => 'required',
            'define_package_id'  => 'required',
            'payment_mode' => 'required',
        ]);
        
        $response = array();
        $transaction_qry = DB::transaction(function () use ($request, $postData,$response) {
            ########## check patient is valid or not
            $opdConslt = get_opd_consultations_selected_row_by_opid($postData['cart_opid']);
            $patient = Patient::where('patient_code',$postData['cart_uhid'])->first();
            if($patient->patient_type=='external')
            {
                $postData['paid_amount'] = 0;
            }
            if($patient->patient_type=='internal')
            {
                $postData['paid_amount'] = $postData['paid_amount'];
            }
            if($opdConslt==true)
            {
                ########## if patient is valid then check package details is valid or not
                $definePackage = $definePackages = DB::table('mediclaim_define_packages')->where(['status'=>1,'id'=>$postData['define_package_id']])->first();
                $packageDtl = DB::table('mediclaim_package_details')->select('id','group_code','package_id','hospital_charge','pharmacy_charge','implants_charge','total_charge')->where(['package_id'=>$postData['define_package_id']])->first();
                if($packageDtl==true)
                {
                    ########## if package detail is valid then check package services added or not
                    $packageServices = DB::table('mediclaim_service_package_masters')->where(['group_code'=>$definePackage->group_code,'package_head_id'=>$definePackage->package_head_id,'package_id'=>$postData['define_package_id']])->where(['status'=>1])->get();
                    if(count($packageServices)>0)
                    {
                        ########## if package service added then make package booking proccess
                        // store data into package service table
                        
                        if($postData['paid_amount']>0)
                        {
                            $receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                        }
                        else
                        {
                            $receipt_no = Auth()->User()->id.'/'.mt_rand(000,999).get_today_order_id('/OPD/PAC/NO/'.$consult_short_type, 'opd_packages');
                        }
                        $insert_timestmp = $this->currentTimeStamp;
                        $billNo = global_hospital_bill_no(); 
                        $qr_code_name = url("opd/opd_packages/".str_replace('/','_',$receipt_no)."/invoice/".$this->currentTimeStamp);
                        $qrcode=$this->currentTimeStamp.'.png';
                        $path= website_setting()->assets.'/qr_code/opd_packages/'.$qrcode;
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                        
                        $uhid = $opdConslt->member_code; $opid = $opdConslt->op_id;
                        $service_type = 'OPD'; $patient_type = $opdConslt->consultation_type;
                        $consult_short_type = ($opdConslt->consultation_type=='internal') ? "INT" : "EXT";
                        $link_module_status = 0; 
                        $i=1; 
                        $request_id = get_today_order_id('REQ/OPD/PAC/'.$consult_short_type, 'request_sample_collections');
                        $opd_service_cart_order_id = array();
                        // store data into package service cart table as per opd services
                        foreach($packageServices as $packageService)
                        {

                            $link_module_id = get_service_head($packageService->service_head_id)->link_services;
                            $link_module_name = @get_link_modules_by_id($link_module_id)->name;
                            $cart_order_id = time().Auth()->User()->id.$i++;
                            array_push($opd_service_cart_order_id, $cart_order_id);
                            if($link_module_id !='' && $link_module_name!='')
                            {
                                $link_module_status = 1;
                                if($link_module_id==1)
                                {
                                    $link_module_code = "Laboratory";
                                }
                                if($link_module_id==2)
                                {
                                    $link_module_code = "Diagnostic";
                                }
                                
                            }
                            ########## insert data in opd service cart.
                            $packageCartOrderId = 'OPD/PAC/'.$cart_order_id;
                            $db = new OpdPackageCart;
                            $db->order_id = $packageCartOrderId;
                            $db->bill_no = $billNo;
                            $db->receipt_no = $receipt_no;
                            $db->request_id = $request_id;
                            $db->link_module_id = $link_module_id;
                            $db->link_module_name = $link_module_name;
                            $db->quantity = $packageService->quantity;
                            $db->service_type = $opdConslt->consultation_type;
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->time_stamp = time();
                            $db->uhid = $opdConslt->member_code;
                            $db->opid = $opdConslt->op_id;
                            $db->company_id = $opdConslt->company_id;
                            $db->department_id = $opdConslt->department_id;
                            $db->package_group_code = $definePackage->group_code;
                            $db->package_head_id = $definePackage->package_head_id;
                            $db->define_package_id = $postData['define_package_id'];
                            $db->define_package_detail_id = $packageDtl->id;
                            $db->service_head_id = $packageService->service_head_id;
                            $db->service_master_id = $packageService->service_master_code;
                            $db->save();
                            ########## instert data into token table ##########
                            $insToken = new Hospital_token;
                            $insToken->uid = Str::uuid()->toString();
                            $insToken->token_no = get_today_order_id('TOKEN/NO', 'hospital_tokens');
                            $insToken->token_for = $link_module_code.'Package';
                            $insToken->token_for_receipt_no = $receipt_no;
                            $insToken->cart_order_id = $packageCartOrderId;
                            $insToken->uhid = $opdConslt->member_code;
                            $insToken->ipid_opid = $opdConslt->op_id;
                            $insToken->link_module_id = $link_module_id;
                            $insToken->patient_type = $patient->patient_type;
                            $insToken->assign_no = 0;
                            $insToken->center_code = Auth()->User()->center_code;
                            $insToken->created_by_id = Auth()->User()->id;
                            $insToken->created_by_name = Auth()->User()->name;
                            $insToken->status = 0;
                            $insToken->time_stamps = time();
                            $insToken->save();
                        }
                        // insert opd service data 
                        $Ins = new OpdPackage;
                        $Ins->bill_no = $billNo;
                        $Ins->receipt_no  = $receipt_no;
                        $Ins->request_no  = $request_id;
                        $Ins->qr_code = $qrcode;
                        $Ins->request_no = $request_id;
                        $Ins->hospital_amt = $packageDtl->hospital_charge;
                        $Ins->pharmacy_amt = $packageDtl->pharmacy_charge;
                        $Ins->implant_amt = $packageDtl->implants_charge;
                        $Ins->total_amt = $packageDtl->total_charge;
                        ##########  make opd service discount
                        if(($postData['package_discount_percent']>0 || $postData['package_discount_percent']<=100) && $postData['package_discount_percent']==true)
                        {
                            #####  calculate discount 
                            $package_discount_amount = ($postData['package_discount_percent'] * $packageDtl->total_charge) /100;

                            $discount_flag=0;
                            $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'OPDPackage'])->first();
                            ##########  update opd service discount
                            if($discount_status->permission=='direct')
                            {
                                $discount_flag=1;
                                $discountApplySuccessfully=1;
                                $Ins->discount_percnet = @$postData['package_discount_percent'];
                                $Ins->discount_amount = $package_discount_amount;
                                ########## variable for modify discount status
                                $dist_status = 2;
                                $approval_status = 1;
                                $msg = 'Discount Apply successfully.';
                            
                                ##########  after complete discount insert discount approval
                                $discount_receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals'); 
                                $qr_code_name = $this->qr_code_name;
                                $qrcode=$qr_code_name.'.png';
                                $qr_code_path = 'hospital_discount';
                                for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                                $db = new Hospital_discount_approval;
                                $db->receipt_no = $billNo;
                                $db->uhid = $opdConslt->member_code;
                                $db->opid_ipid = $opdConslt->op_id;
                                $db->qr_code = $qrcode;
                                $db->service_type = $this->order_mode;
                                $db->service_name = "package";
                                $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                $db->discount_percent = $postData['package_discount_percent'];
                                $db->total_discount_amt = round($package_discount_amount);
                                $db->remark = "Direct Discount Applied By Package";;
                                $db->center_code = Auth()->User()->center_code;
                                $db->created_by_id = Auth()->User()->id;
                                $db->created_by_name = Auth()->User()->name;
                                $db->timestamp = time();
                                $db->status = $approval_status;
                                $db->save();
                                $Hospital_discount_approval_id = DB::getPDO()->lastInsertId();
                                ##########  insert data in admin discount approvals table
                                $ins = new Admin_discount_approval;
                                $ins->dis_approval_rec_no = $order_receipt_no;
                                $ins->uhid = $opdConslt->member_code;
                                $ins->opid_ipid = $opdConslt->op_id;
                                $ins->service_type = $this->order_mode;
                                $ins->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                $db->discount_percent = $postData['package_discount_percent'];
                                $ins->total_discount_amt = round($package_discount_amount);
                                $ins->level_one_remark = $msg;
                                $ins->level_one_status = $approval_status;
                                $ins->approved_by_id_level_one = Auth()->User()->id;
                                $ins->approved_by_name_level_one = Auth()->User()->name;
                                $ins->level_one_center_code = Auth()->User()->center_code;
                                $ins->level_one_timestamp = time();
                                $ins->status = $approval_status;
                                $ins->save();
                                
                            }
                            if($discount_status->permission=='pending')
                            {
                                $discount_flag =1;
                                $Ins->discount_percnet = 0;//@$postData['package_discount_percent'];
                                $Ins->discount_amount = 0;//$package_discount_amount;
                                ##########  insert data in admin discount approvals table
                                $discount_receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals'); 
                                $qr_code_name = $this->qr_code_name;
                                $qrcode=$qr_code_name.'.png';
                                $qr_code_path = 'hospital_discount';
                                for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                                $db = new Hospital_discount_approval;
                                $db->receipt_no = $billNo;
                                $db->uhid = $opdConslt->member_code;
                                $db->opid_ipid = $opdConslt->op_id;
                                $db->qr_code = $qrcode;
                                $db->service_type = $this->order_mode;
                                $db->service_name = "package";
                                $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                                $db->discount_percent = $postData['package_discount_percent'];
                                $db->total_discount_amt = $package_discount_amount;
                                $db->remark = "Discount Request By Package";
                                $db->center_code = Auth()->User()->center_code;
                                $db->created_by_id = Auth()->User()->id;
                                $db->created_by_name = Auth()->User()->name;
                                $db->timestamp = time();
                                $db->status = 0;
                                $db->save();
                                $Hospital_discount_approval_id = DB::getPDO()->lastInsertId(); 
                            }
                        }
                        $Ins->paid_amount = $postData['paid_amount'];
                        $Ins->remarks = $postData['remarks'];
                        $Ins->payment_mode = $postData['payment_mode'];
                        $Ins->bank_id = $postData['bank_id'];
                        $Ins->cheque_date = $postData['cheque_date'];
                        $Ins->check_number = $postData['check_number'];
                        $Ins->online_payment_type_id = $postData['online_payment_type_id'];
                        $Ins->online_card_number = $postData['online_card_number'];
                        $Ins->online_bank_id = $postData['online_bank_id'];
                        $Ins->online_reference_no = $postData['online_reference_no'];
                        $Ins->service_type = $opdConslt->consultation_type;
                        $Ins->time_stamp = $insert_timestmp;
                        $Ins->center_code = Auth()->User()->center_code;
                        $Ins->created_by_id = Auth()->User()->id;
                        $Ins->created_by_name = Auth()->User()->name;
                        $Ins->time_stamp = time();
                        $Ins->uhid = $opdConslt->member_code;
                        $Ins->opid = $opdConslt->op_id;
                        $Ins->company_id = $opdConslt->company_id;
                        $Ins->department_id = $opdConslt->department_id;
                        $Ins->package_group_code = $definePackage->group_code;
                        $Ins->package_head_id = $definePackage->package_head_id;
                        $Ins->define_package_id = $postData['define_package_id'];
                        $Ins->define_package_detail_id = $packageDtl->id;
                        $Ins->save();
                        $package_last_ins_id = DB::getPDO()->lastInsertId();
                        ########## if discount are applied then update opd service id hospital_discount_approvals table
                        if($discount_flag==1)
                        {
                            Hospital_discount_approval::where(['id'=>$Hospital_discount_approval_id])->update(['service_id'=>$package_last_ins_id]);
                        }
                        ########## if opd consultation paid amount is less then 0 then make receipt no
                        if($postData['paid_amount']>0)
                        {
                            update_hospital_receipt_no();
                        }
                        ########## update hospital receipt no & bill no
                        update_hospital_bill_no();
                        ########## store opd service data in request sample collection
                        if($link_module_status==1)
                        {
                            $service_mode="package";
                            HospitalController::store_request_sample_collections($receipt_no, $request_id, $lab_link_module_id, $lab_link_module_name, $uhid, $opid, $service_type,$patient_type,$service_mode);
                            
                        }
                        ##########  insert data in hospital transactions ##########
                        ########## variable for hospital transactions
                        $totalPaidAmt = $postData['paid_amount'];//$packageDtl->total_charge - $postData['package_discount_amount'];
                        $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                        $order_receipt_no = $receipt_no;
                        $department_id = $opdConslt->department_id;
                        $op_id = $opid;
                        $order_mode = 'OPD';
                        $order_type = 'OPD Package';
                        $transacton_type = 'credit';
                        $credit = round($totalPaidAmt);
                        $debit = 0;
                        $balance = round($user_hosp_wallet + $totalPaidAmt);
                        $payment_mode =$postData['payment_mode'];
                        $bank_id = $postData['bank_id'];
                        $cheque_date = $postData['cheque_date'];
                        $check_number = $postData['check_number'];
                        $online_payment_type_id = $postData['online_payment_type_id'];
                        $online_card_number = $postData['online_card_number'];
                        $online_bank_id = $postData['online_bank_id'];
                        $online_reference_no = $postData['online_reference_no'];
                        $remarks = $postData['remarks'];
                        $hospital_controller = new HospitalController;
                        $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$op_id,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                        
                        if(true)
                        {
                            ##########  credit data in opd transactions ##########
                            ########## variable for credit opd transactions
                            $transaction_type = 'credit';
                            $transaction_id = 'TXN'.time().Auth()->User()->id;
                            $reason = 'Package Booking';
                            $credit_amount = round($totalPaidAmt);
                            $debit_amount = 0;
                            $remarks = $data['remarks'];
                            HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        }
                        
                        ##########  debit data in opd transactions ##########
                        ########## variable for debit opd transactions
                        $transaction_type = 'debit';
                        $reason = 'Package Booking';
                        $credit_amount = 0;
                        $debit_amount = round($totalPaidAmt);
                        $remarks = $data['remarks'];
                        HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$op_id, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                        ########## update user hospital wallet
                        $hospital_controller->user_hospital_balance($payment_mode,$new_transaction_type="credit", round($totalPaidAmt));
                        $other_url = "/opd/opd_packages/".str_replace('/','_',$receipt_no)."/invoice/".$insert_timestmp;
                        return $response = [
                            'status' => 200,
                            'msg'=> 'Package Booked Successfully.',
                            'msg_code'=>"success",
                            'other_url'=>$other_url,
                        ];
                    }
                    else
                    {
                        return $response = [
                            'status' => 203,
                            'msg'=> 'Package Services Not added Yet.',
                            'msg_code'=>"error",
                            'other_url'=>'',
                        ];
                    }
                }
                else
                {
                    return $response = [
                        'status' => 202,
                        'msg'=> 'Package Details Not added Yet.',
                        'msg_code'=>"error",
                        'other_url'=>'',
                    ];
                }    
            }
            else
            {
                return $response = [
                    'status' => 201,
                    'msg'=> 'Invalid Patient.',
                    'msg_code'=>"error",
                    'other_url'=>'',
                ];
            }
        });
        if($transaction_qry['status']==200)
        {
            $other_url = true;
            return redirect('opd/opd-services')->with([$transaction_qry['msg_code']=>$transaction_qry['msg'], 'other_url'=>$transaction_qry['other_url']]);
        }
        if($transaction_qry['status']!=200)
        {
            return redirect('opd/opd-services')->with([$transaction_qry['msg_code']=>$transaction_qry['msg']]);
        }
    }
    function opd_package_invoice($receipt_no, $timeStmp)
    {
        $page_data = get_current_page_data();
        $result = OpdPackage::where(['receipt_no'=>str_replace('_','/',$receipt_no),'time_stamp'=>$timeStmp])->first();
        $carts = OpdPackageCart::where(['receipt_no'=>str_replace('_','/',$receipt_no)])->get();
        
        return view('opd/opd_package_invoice',['result'=>$result,'opid'=>$opid,'opd_services'=>$opd_services,'carts'=>$carts,'type'=>$type,'page_data'=>$page_data]);
    }
    function old_opd_service_discount(Request $request)
    {
        if($post_data = $request->post())
        {
            $opid = $post_data['opid'];
            $uhid = $post_data['uhid'];
            $opd_service_cart_order_id = array();
            $result_row = Hospital_discount_approval::where(['uhid'=>$uhid,'opid_ipid'=>$opid])->whereIn('status',[0])->first();
            if(false)
            {
                return redirect()->back()->with('error','Discount already Applied.');
            }
            else
            {
                
                ##########  check if scheme discount applied or not
                if($post_data['opd_discount_percent']==null || $post_data['opd_discount_percent']==0 || $post_data['opd_discount_percent']=='')
                {
                    $total_discount_amt = 0;
                    ##########  if service id not empty then proceed service discount.
                    for($i=1; $i<=$post_data['total_cart_service']; $i++)
                    {
                        ##########  check service discount amount is empty or not.
                        if(@$post_data['opd_service_cart_order_id_'.$i]=='' || @$post_data['opd_service_cart_order_id_'.$i]==null)
                        {
                            #####  service is empty discount not apply
                        }
                        else
                        {
                            ##########  check discount amount is between 0 or 100 
                            if(@$post_data['discount_type_amt_'.$i]==0 || @$post_data['discount_type_amt_'.$i]>=100)
                            {
                                
                            }                   
                            else
                            {
                                $total_discount_amt += $post_data['discount_type_amt_'.$i];
                                array_push($opd_service_cart_order_id, $post_data['opd_service_cart_order_id_'.$i]);
                                ##########  if service discout amount is not empty or 0 then apply discount.
                                $service_order_id =  $post_data['opd_service_cart_order_id_'.$i];
                                $cart_service_row = get_opd_service_cart_row_by_opid($service_order_id);
                                $service_discount_type = $post_data['discount_type_'.$i];
                                $discount_type_amt = $post_data['discount_type_amt_'.$i];
                                if($service_discount_type=='percent')
                                {
                                    $discount_amt = ($cart_service_row->opd_service_charge*$discount_type_amt)/100;
                                }
                                if($service_discount_type=='fixed')
                                {
                                    $discount_amt = $cart_service_row->opd_service_charge - $discount_type_amt;
                                }
                                $up['discount_status'] = 1;
                                $up['discount_type'] = $service_discount_type;
                                $up['discount_type_amount'] = round($discount_type_amt);
                                $up['net_discount_amount'] = round($discount_amt);
                                $up['discount_by_user_id'] = $post_data['user_id'];
                                $up['discount_by_user_name'] = get_user_by_id($post_data['user_id'])->name;
                                $up['discount_remarks'] = $post_data['remarks'];
                                $up['discount_date'] = time();
                                OPD_Service_cart::where(['order_id'=>$service_order_id,'uhid'=>$uhid,'opid'=>$opid])->update($up);
                            }
                        }
                    }
                    if(count($post_data['opd_service_receipt_no'])>0)
                    {
                        for($j=0; $j<count($post_data['opd_service_receipt_no']); $j++)
                        {
                            $opd_service_recp_no = $post_data['opd_service_receipt_no'][$j];
                            $opd_service = get_opd_service_row_by_opid('receipt_no',$opd_service_recp_no);
                            ##########  check opd service balance amount is due or not
                            if(@$opd_service->balance_amt==0 || @$opd_service->balance_amt=='' || @$opd_service->balance_amt==null)
                            {
                                #####   if due amount is null or 0 then discount not allowed.
                            }
                            else
                            {
                                ##########  update opd service discount
                                if(@$service_discount_type=='percent')
                                {
                                    $net_service_discount = ($opd_service->balance_amt * $total_discount_amt)/100;
                                    $discount_percent = $total_discount_amt;                               
                                }
                                if(@$service_discount_type=='fixed')
                                {
                                    $net_service_discount = $opd_service->balance_amt - $total_discount_amt;
                                    $discount_percent = $opd_service->balance_amt / $total_discount_amt;
                                }
                                $upI['discount_status'] = 1;
                                $upI['discount_percent'] = $discount_percent;
                                $upI['discount_amount'] = round($net_service_discount);
                                $upI['net_discount_amount'] = round($net_service_discount);
                                $upI['discount_by_user_id'] = $post_data['user_id'];
                                $upI['discount_by_user_name'] = get_user_by_id($post_data['user_id'])->name;
                                $upI['discount_remarks'] = $post_data['remarks'];
                                $upI['discount_date'] = time();
                                OPD_Service::where(['receipt_no'=>$opd_service_recp_no,'uhid'=>$uhid,'opid'=>$opid])->update($upI);
                            }
                        }
                    }
                }
                else
                {
                    ##########  if opd service is empty or not
                    if(count($post_data['opd_service_receipt_no'])>0)
                    {
                        $net_service_discount =  $post_data['opd_discount_fixed'] / count($post_data['opd_service_receipt_no']);
                        $total_scheme_discount_amt = $total_discount_amt = $post_data['opd_discount_fixed'];
                        for($j=0; $j<count($post_data['opd_service_receipt_no']); $j++)
                        {
                            $opd_service_recp_no = $post_data['opd_service_receipt_no'][$j];
                            $opd_service = get_opd_service_row_by_opid('receipt_no',$opd_service_recp_no);
                            ##########  check opd service balance amount is due or not
                            if(@$opd_service->balance_amt==0 || @$opd_service->balance_amt=='' || @$opd_service->balance_amt==null)
                            {
                                #####   if due amount is null or 0 then discount not allowed.
                            }
                            else
                            {
                                ########## if due amount is pending then apply discount.
                                #####   get opd service cart result by receipt no.
                                $service_carts = get_opd_service_cart_result_by_type_id('receipt_no',$opd_service_recp_no,$opid,$uhid);
                                foreach($service_carts as $service_cart)
                                {
                                    #####   update opd service cart discount.
                                    $net_cart_discount = ($service_cart->opd_service_charge * $post_data['opd_discount_percent']) / 100;
                                    array_push($opd_service_cart_order_id, $service_cart->order_id);
                                    $up['discount_status'] = 1;
                                    $up['discount_type'] = 'percent';
                                    $up['discount_type_amount'] = $post_data['opd_discount_percent'];
                                    $up['net_discount_amount'] = round($net_cart_discount);
                                    $up['discount_by_user_id'] = $post_data['user_id'];
                                    $up['discount_by_user_name'] = get_user_by_id($post_data['user_id'])->name;
                                    $up['discount_remarks'] = $post_data['remarks'];
                                    $up['discount_date'] = time();
                                    OPD_Service_cart::where(['order_id'=>$service_cart->order_id,'uhid'=>$uhid,'opid'=>$opid])->update($up);
                                }
                                ##########  update opd service discount
                                #####   update opd service cart discount.
                                // $net_service_discount = ($opd_service->balance_amt * $post_data['opd_discount_percent']) / 100;
                                $upI['discount_status'] = 1;
                                $upI['discount_percent'] = $post_data['opd_discount_percent'];
                                $upI['discount_amount'] = round($net_service_discount);
                                $upI['net_discount_amount'] = round($net_service_discount);
                                $upI['discount_by_user_id'] = $post_data['user_id'];
                                $upI['discount_by_user_name'] = get_user_by_id($post_data['user_id'])->name;
                                $upI['discount_remarks'] = $post_data['remarks'];
                                $upI['discount_date'] = time();
                                OPD_Service::where(['receipt_no'=>$opd_service_recp_no,'uhid'=>$uhid,'opid'=>$opid,'discount_status'=>0])->update($upI);
                            }
                        }
                    }
                    else
                    {
                        return redirect()->back()->with('error','Discount amount is empty.');
                    }
                }
                ##########  after complete discount insert discount approval 
                $qr_code_name = $this->qr_code_name;
                $qrcode=$qr_code_name.'.png';
                $qr_code_path = 'hospital_discount';
                for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                $db = new Hospital_discount_approval;
                $db->receipt_no = get_today_order_id('OPD/DIS', 'hospital_discount_approvals');
                $db->uhid = $uhid;
                $db->opid_ipid = $opid;
                $db->qr_code = $qrcode;
                $db->service_type = $this->order_mode;
                $db->cart_service_order_id = implode(', ', $opd_service_cart_order_id);
                $db->total_discount_amt = $post_data['opd_discount_fixed'];
                $db->remark = $post_data['remarks'];
                $db->center_code = Auth()->User()->center_code;
                $db->created_by_id = Auth()->User()->id;
                $db->created_by_name = Auth()->User()->name;
                $db->timestamp = time();
                $db->save();
                return redirect()->back()->with('success','Discount Go for Apprroval.');
            }
        }
    }
    
    function opd_service_slip(Request $request,$id)
    {
        $page_data = array("page_title" => "OPD Service Details", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = OPD_Consultation::where('op_id',$opid)->first();
        $opd_services = OPD_Service::where('opid',$opid)->first();
        $dompdf = new Dompdf();
        ##########  code for view pdf
        $dompdf->loadHtml(view('opd/opd_consultation_receipt',['result'=>$result]));
        $dompdf->setPaper('A4', 'portrait');   // set pdf size
        $dompdf->render();      //  render html as pdf
        $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
        return view('opd/opd_consultation_receipt');
    }
    function opd_service_print(Request $request,$id,$type="")
    {
        // 'cancellation_receipt_no','=',NULL
        $page_data = get_current_page_data();
        $opd_const = OPD_Service::select('id','opid')->where('id',$id)->first();
        $opid = $opd_const->opid;
        $result = OPD_Consultation::where('op_id',$opid)->first();
        $opd_services = OPD_Service::where('id',$id)->first();
        $page_data['refund'] = OPD_Refund::where(['service_receipt_no'=>$opd_services->receipt_no])->first();
        $opd_service_carts = OPD_Service_cart::where(['receipt_no'=>$opd_services->receipt_no,'opid'=>$opd_services->opid])->get();
        $page_data['bill_detail'] = HospitalController::get_opd_service_bill_receipt_detail($id, $opd_services->timestamp);
        return view('opd/opd_service_print',['result'=>$result,'opid'=>$opid,'opd_services'=>$opd_services,'opd_service_carts'=>$opd_service_carts,'type'=>$type,'page_data'=>$page_data]);
    }
    function opd_service_receipt(Request $request,$id="")
    {
        if($id)
        {
            $opd_const = OPD_Service::select('id','opid')->where('id',$id)->first();
            $opid = $opd_const->opid;
        }
        else
        {
            $opid = @$request->get('opid');
        }
        // $opid = $request->get('opid');
        $page_data = array("page_title" => "OPD Service", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = OPD_Consultation::where('op_id',$opid)->first();
        $opd_services = OPD_Service::where('opid',$opid)->first();
        $opd_service_carts = OPD_Service_cart::where('receipt_no',$opd_services->receipt_no)->get();
        $dompdf = new Dompdf();
        if($id)
        {
            $dompdf->loadHtml(view('opd/opd_service_receipt',['result'=>$result,'opid'=>$opid,'opd_services'=>$opd_services,'opd_service_carts'=>$opd_service_carts]));
            $dompdf->setPaper('A4', 'portrait');   // set pdf size
            $dompdf->render();      //  render html as pdf
            $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
            return view('opd/opd_service_receipt');
            
        }
        else
        {
            
            $pdf_view = PDF::loadview('opd/opd_service_receipt',['result'=>$result,'opid'=>$opid,'opd_services'=>$opd_services,'opd_service_carts'=>$opd_service_carts]);
            $name_pdf = $opid;
            return $pdf_view->download($name_pdf.".pdf");
        }
        
    }
    function opd_service_details(Request $request, $id='')
    {
        if($id)
        {
            $opd_const = OPD_Service::select('id','opid')->where('id',$id)->first();
            $opid = $opd_const->opid;
        }
        else
        {
            $opid = @$request->get('opid');
        }
        // $opid = $request->get('opid');
        $page_data = array("page_title" => "OPD Service", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $result = OPD_Consultation::where('op_id',$opid)->first();
        $opd_services = OPD_Service::where('opid',$opid)->first();
        $opd_service_carts = OPD_Service_cart::where('receipt_no',$opd_services->receipt_no)->get();
        return view('opd/opd_service_details',['result'=>$result,'page_data'=>$page_data,'opid'=>$opid,'opd_services'=>$opd_services,'opd_service_carts'=>$opd_service_carts]);
    }
    function opd_payments(Request $request)
    {
        $page_data = array("page_title" => "OPD Payments", "page_url" => "opd/opd-services",'store_url'=>'opd/store-opd-payments');
        $results =OPD_Consultation::whereIn('status',[0,1])->where(['consultation_type'=>Auth()->User()->user_type])->whereBetween('created_at',[$this->current_from_date,$this->current_to_date])->orderBy('id','DESC')->paginate(150);
        return view('opd/opd_payments',['results'=>$results,'page_data'=>$page_data]);
    }
    function opd_payment(Request $request, $id='', $timestamp='')
    {
        $page_data = array("page_title" => "OPD Payments", "page_url" => "opd/opd-services",'store_url'=>'opd/store-opd-payments');
        if($post_data=$request->post())
        {
            $result = OPD_Consultation::where(['op_id'=>$post_data['opid']])->first();
            if(get_company_by_id($result->company_id)->type==1 || get_company_by_id($result->company_id)->type==6 || get_company_by_id($result->company_id)->type==7)
            {
                $mediclaim = 1;
                $page_data['opd_bill_details'] = HospitalController::get_opd_bill_details_by_opid_uhid($result->op_id,$result->member_code);
                return view('opd/opd_payment',['result'=>$result,'page_data'=>$page_data,'mediclaim'=>$mediclaim]);
            }
            else
            {
                return redirect()->back()->with('error','This Patient Not in Insurance Head.');
            }
        }
        
        $result = OPD_Consultation::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        
        $page_data['opd_bill_details'] = HospitalController::get_opd_bill_details_by_opid_uhid($result->op_id,$result->member_code);
        return view('opd/opd_payment',['result'=>$result,'page_data'=>$page_data]);
    }
    function opd_refund(Request $request)
    {
        $page_data = array("page_title" => "OPD Refund", "page_url" => "opd/transaction/opd-refund",'store_url'=>'opd/transaction/store-opd-refund');
        $results =OPD_Consultation::whereIn('status',[0,1])->where(['consultation_type'=>Auth()->User()->user_type])->whereBetween('created_at',[$this->current_from_date,$this->current_to_date])->orderBy('id','DESC')->paginate(150);
        return view('opd/opd_refund',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_opd_refund(Request $request)
    {
        if($post_data = $request->post())
        {
            // dd($post_data);
            if($post_data['refund_request_id']==true)
            {
                if($post_data['service_mode']=='service')
                {
                    for($i=0; $i<count($post_data['refund_request_id']); $i++)
                    {
                        $refund_request_id = $post_data['refund_request_id'][$i];
                        $opd_service = DB::table('opd_services')->where(['id'=>$refund_request_id])->first();
                        if($opd_service==true)
                        {
                            #####   generate qr code with global function
                            $qr_code_name = $this->qr_code_name;
                            $qrcode=$qr_code_name.'.png';
                            $qr_code_path = 'opd_refund';
                            for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                            $db = new OPD_Refund;
                            $db->receipt_no = get_today_order_id('OPD/REF', 'opd_refunds');
                            $db->uhid = $post_data['uhid'];
                            $db->opid_ipid = $post_data['opid'];
                            $db->qr_code = $qrcode;
                            $db->service_type = $this->order_mode;
                            $db->service_mode = $post_data['service_mode'];
                            $db->service_receipt_no = $opd_service->receipt_no;
                            $db->cart_service_order_id = $post_data['cancel_order_id'];
                            $db->total_refund_amt = $post_data['refund_request_amount'];
                            $db->remark = $post_data['remarks'];
                            $db->center_code = Auth()->User()->center_code;
                            $db->created_by_id = Auth()->User()->id;
                            $db->created_by_name = Auth()->User()->name;
                            $db->timestamp = time();
                            $db->save();
                            return redirect()->back()->with('success','Refund Request send successfully.');    
                        }
                        else
                        {
                            return redirect()->back()->with('error','Bill Not Selected.');
                        }
                    }
                }
                if($post_data['service_mode']=='package')
                {
                    $package_bill_detail = HospitalController::get_opd_package_bill_details($post_data['refund_request_id'][0]);
                    
                    $opd_package_refund = DB::table('opd_refunds')->where(['service_type'=>$this->order_mode,'service_mode'=>$post_data['service_mode'],'service_receipt_no'=>$package_bill_detail->receipt_no])->where('status','!=',2)->first();
                    $package_order_id = [];
                    foreach($package_bill_detail['opd_package_carts'] as $opd_package_cart)
                    {
                        $package_order_id[] = $opd_package_cart->order_id;
                    }
                    if($opd_package_refund==false)
                    {
                        #####   generate qr code with global function
                        $qr_code_name = $this->qr_code_name;
                        $qrcode=$qr_code_name.'.png';
                        $qr_code_path = 'opd_refund';
                        for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                        $db = new OPD_Refund;
                        $db->receipt_no = get_today_order_id('OPD/REF', 'opd_refunds');
                        $db->uhid = $post_data['uhid'];
                        $db->opid_ipid = $post_data['opid'];
                        $db->qr_code = $qrcode;
                        $db->service_type = $this->order_mode;
                        $db->service_mode = $post_data['service_mode'];
                        $db->service_receipt_no = $package_bill_detail['receipt_no'];
                        $db->cart_service_order_id = implode(',', $package_order_id);
                        $db->total_refund_amt = $package_bill_detail['all_total_paid_amt'];
                        $db->remark = $post_data['remarks'];
                        $db->center_code = Auth()->User()->center_code;
                        $db->created_by_id = Auth()->User()->id;
                        $db->created_by_name = Auth()->User()->name;
                        $db->timestamp = time();
                        $db->save();
                        return redirect()->back()->with('success','Refund Request send successfully.');    
                    }
                    else
                    {
                        return redirect()->back()->with('error','Invalid Refund Request.');
                    }
                }
            }
            else
            {
                return redirect()->back()->with('error','Bill Not Selected.');
            }
            // dd($post_data); // store_opd_refund
            // if($post_data['cart_service_order_id']=='')
            // {
            //     return redirect()->back()->with('error','Invalid Data.');
            // }
            // else
            // {
                
            //     #####   generate qr code with global function
            //     $qr_code_name = $this->qr_code_name;
            //     $qrcode=$qr_code_name.'.png';
            //     $qr_code_path = 'opd_refund';
            //     for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
            //     $db = new OPD_Refund;
            //     $db->receipt_no = get_today_order_id('OPD/REF', 'opd_refunds');
            //     $db->uhid = $post_data['uhid'];
            //     $db->opid_ipid = $post_data['opid'];
            //     $db->qr_code = $qrcode;
            //     $db->service_type = $this->order_mode;
            //     $db->service_receipt_no = implode(", ",$post_data['service_receipt_no']);
            //     $db->cart_service_order_id = implode(", ",$post_data['cart_service_order_id']);
            //     $db->total_refund_amt = $post_data['total_opd_refund_amount'];
            //     $db->remark = $post_data['remarks'];
            //     $db->center_code = Auth()->User()->center_code;
            //     $db->created_by_id = Auth()->User()->id;
            //     $db->created_by_name = Auth()->User()->name;
            //     $db->timestamp = time();
            //     $db->save();
            //     return redirect()->back()->with('success','Refund Request send successfully.');
            // }
        }
    }
    function get_opd_refund_row_by_opid(Request $request)
    {
        $data = $request->all(); 
        $result_row = DB::table('opd_refunds')->where(['opid_ipid'=>$data['opid']])->first();
        if($result_row)
        {
            $response = [
                'data' => $result_row,
                'status' => 200,
                'msg' => 'Data Found',
            ];
        }
        else
        {
            $response = [
                'data' => $result_row,
                'status' => 201,
                'msg' => 'Data not Found',
            ];
        }
        return json_encode($response);
    }
    function opd_refund_payment(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'uhid'  => 'required',
                'opid'  => 'required',
                'total_opd_refund_amount'  => 'required',
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
           
            $results = DB::table('opd_refunds')->where(['status'=>'1','uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['opid']])->get();
            $uhid = $post_data['uhid'];
            $opid = $post_data['opid'];
            if(count($results)>0)
            {
                foreach($results as $result_row)
                {
                    ##########  insert data in opd transaction table
                    $order_receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                    OPD_Refund::where(['id'=>$result_row->id])->update(['status'=>3,'timestamp'=>$order_receipt_no]);
                    if($result_row->service_mode=='service')
                    {
                        $opd_service_row = DB::table('opd_services')->where(['receipt_no'=>$result_row->service_receipt_no,'opid'=>$result_row->opid_ipid])->first();
                        // update opd service row by receipt no
                        DB::table('opd_services')->where(['receipt_no'=>$result_row->service_receipt_no,'opid'=>$result_row->opid_ipid])->update(['refund_amount'=>$opd_service_row->refund_amount+$result_row->total_refund_amt]);
                        

                        ########  variables for other transactions
                        $reason = 'Service Cancellation Refund';
                    }
                    if($result_row->service_mode=='package')
                    {
                        ##### get package row
                        $package = DB::table('opd_packages')->where(['receipt_no'=>$result_row->service_receipt_no])->first();
                        #####  update package row
                        DB::table('opd_packages')->where(['receipt_no'=>$result_row->service_receipt_no])->Update(['refund_amount'=>$package->paid_amount,'cancellation_receipt_no'=>$order_receipt_no]);
                        DB::table('opd_package_carts')->where(['bill_no'=>$package->bill_no])->update(['cancellation_receipt_no'=>$order_receipt_no]);
                        ##### update package cart 
                        ########  variables for other transactions
                        $reason = 'Package Cancellation Refund';
                    }
                    // $order_receipt_no = $result_row->receipt_no;
                    $transacton_type = 'debit';
                    $reason = $reason;
                    $credit_amount = 0;
                    $debit_amount = $result_row->total_refund_amt;
                    $remarks = @$post_data['remarks'];
                    $payment_mode = @$post_data['payment_mode'];
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                    HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transacton_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                    
                    ########## update user hospital wallet
                    
                    ########## variable for hospital transactions
                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                    $department_id = get_opd_consultation_row_by_opid($opid)->department_id;
                    $order_mode = 'OPD';
                    $order_type = $reason;
                    $credit = 0;
                    $debit = $result_row->total_refund_amt;
                    $balance = $user_hosp_wallet - $result_row->total_refund_amt;
                    $paid_amount = $result_row->total_refund_amt;
                    $payment_mode = $post_data['payment_mode'];
                    $remarks = @$post_data['remarks'];
                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$opid,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                    #########################################################################################
                    $hospital_controller->user_hospital_balance($payment_mode,$new_transacton_type="debit", $paid_amount);
                    // $hospitsal_controller->user_hospital_wallet($balance);
                    // $row_id = $result_row->id;
                    // $row_timestamp = $result_row->timestamp;
                    // $other_url = "$row_id/opd-refund-receipt/$row_timestamp";
                    // //return redirect('opd/opd-consultation')->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
                    // return redirect()->back()->with(['success'=>'OPD Payment Refund Successfully Done.','other_url'=>$other_url]);
                }
                return redirect("opd/transaction/opd-receipt/".str_replace('/','_',$post_data['opid']))->with(['success'=>'OPD Payment Refund Successfully Done.']);
            }
            else
            {
                return redirect()->back()->with('success','Invalid transactions.');
            }
        }
    }
    function new_new_opd_refund_payment(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'uhid'  => 'required',
                'opid'  => 'required',
                'total_opd_refund_amount'  => 'required|integer',
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
            $where_condition['id'] = $post_data['opd_refund_id'];
            $uhid = $where_condition['uhid'] = $post_data['uhid'];
            $opid = $where_condition['opid_ipid'] = $post_data['opid'];
            $where_condition['status'] = 1;
            $column_name = array('id','uhid','opid_ipid','status','receipt_no','total_refund_amt','timestamp');
            $result_row = get_row_with_where_condition_with_selected_column('opd_refunds',$where_condition,$column_name);
            if($result_row==true)
            {
                // update opd service row rufund amount
                $opd_service_row = DB::table('opd_services')->where(['receipt_no'=>$result_row])->first();
                $refund_amount = $opd_service_row + $result_row->total_refund_amt;
                DB::table('opd_services')->where(['receipt_no'=>$result_row])->update(['refund_amount']);
                // dd($post_data);
                ##########  insert data in opd transaction table
                OPD_Refund::where($where_condition)->update(['status'=>3]);
                $order_receipt_no = $result_row->receipt_no;
                $transacton_type = 'debit';
                $reason = 'Service Cancellation Refund';
                $credit_amount = 0;
                $debit_amount = $result_row->total_refund_amt;
                $remarks = @$post_data['remarks'];
                $payment_mode = @$post_data['payment_mode'];
                $bank_id = $post_data['bank_id'];
                $cheque_date = $post_data['cheque_date'];
                $check_number = $post_data['check_number'];
                $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                $online_card_number = $post_data['online_card_number'];
                $online_bank_id = $post_data['online_bank_id'];
                $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transacton_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                
                ########## update user hospital wallet
                
                ########## variable for hospital transactions
                $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                $department_id = get_opd_consultation_row_by_opid($opid)->department_id;
                $order_mode = 'OPD';
                $order_type = 'Service Cancellation Refund';
                $credit = 0;
                $debit = $result_row->total_refund_amt;
                $balance = $user_hosp_wallet - $result_row->total_refund_amt;
                $paid_amount = $result_row->total_refund_amt;
                $payment_mode = $post_data['payment_mode'];
                $remarks = @$post_data['remarks'];
                $hospital_controller = new HospitalController;
                $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$opid,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                #########################################################################################
                $hospital_controller->user_hospital_balance($payment_mode,$new_transacton_type="debit", $paid_amount);
                // $hospitsal_controller->user_hospital_wallet($balance);
                $row_id = $result_row->id;
                $row_timestamp = $result_row->timestamp;
                $other_url = "$row_id/opd-refund-receipt/$row_timestamp";
                //return redirect('opd/opd-consultation')->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
                return redirect()->back()->with(['success'=>'OPD Payment Refund Successfully Done.','other_url'=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('success','Invalid transactions.');
            }
        }
    }
    function new_opd_refund_payment(Request $request)
    {
        if($post_data = $request->post())
        {
            $request->validate([
                'uhid'  => 'required',
                'opid'  => 'required',
                'total_opd_refund_amount'  => 'required|integer',
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
           
            $where_condition['id'] = $post_data['opd_refund_id'];
            $uhid = $where_condition['uhid'] = $post_data['uhid'];
            $opid = $where_condition['opid_ipid'] = $post_data['opid'];
            $where_condition['status'] = 1;
            $column_name = array('id','uhid','opid_ipid','status','receipt_no','total_refund_amt','timestamp','service_receipt_no','cart_service_order_id');
            $result_row = get_row_with_where_condition_with_selected_column('opd_refunds',$where_condition,$column_name);
            if($result_row==true)
            {
                // echo $result_row->cart_service_order_id;
                $opd_services = explode(',',$result_row->service_receipt_no);
                $opd_service_cart_array = explode(',',str_replace(', ',',',$result_row->cart_service_order_id));
                // echo '<pre>'; print_r($opd_service_cart_array);
                for($opd_service_inc=0; $opd_service_inc<count($opd_services); $opd_service_inc++)
                {
                    $opd_service_receipt_no = str_replace(' ', '', $opd_services[$opd_service_inc]);
                    $opdService = DB::table('opd_services')->select('receipt_no','refund_amount')->where(['receipt_no'=>$opd_service_receipt_no])->first();
                    $service_carts = DB::table('opd_service_carts')->where(['receipt_no'=>$opdService->receipt_no])->get();
                    $total_cancel_service_charge =0;  $total_cancel_service_discount=0;
                    $new_total_cancel_service_charge =0; $new_total_cancel_service_discount=0;
                    foreach($service_carts as $service_cart)
                    {
                        $new_total_cancel_service_charge += $service_cart->opd_service_charge;
				        $new_total_cancel_service_discount += $service_cart->net_discount_amount;
                        if(in_array($service_cart->cancellation_order_id,$opd_service_cart_array))
                        {
                            $total_cancel_service_charge += $service_cart->opd_service_charge;
				            $total_cancel_service_discount += $service_cart->net_discount_amount;
                            DB::table('opd_service_carts')->where(['id'=>$service_cart->id])->update(['refund_status'=>1]);
                        }
                    }
                    echo $new_total_cancel_service_charge.' - '.$total_cancel_service_charge;
                    echo '<br>';
                    
                    
                    // print_r($opdService);
                }
                dd($result_row);
                ##########  update opd service refund amount
                $opdService = DB::table('opd_services')->select('receipt_no','refund_amount')->where(['receipt_no'=>$result_row->service_receipt_no])->first();
                $refundAmount = $opdService->refund_amount + $result_row->total_refund_amt;
                DB::table('opd_services')->where(['receipt_no'=>$result_row->service_receipt_no])->update(['refund_amount'=>$refundAmount]);
                ##########  insert data in opd transaction table
                OPD_Refund::where($where_condition)->update(['status'=>3]);
                $order_receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                $transacton_type = 'debit';
                $reason = 'Service Cancellation Refund';
                $credit_amount = 0;
                $debit_amount = $result_row->total_refund_amt;
                $remarks = @$post_data['remarks'];
                $payment_mode = @$post_data['payment_mode'];
                $bank_id = $post_data['bank_id'];
                $cheque_date = $post_data['cheque_date'];
                $check_number = $post_data['check_number'];
                $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                $online_card_number = $post_data['online_card_number'];
                $online_bank_id = $post_data['online_bank_id'];
                $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transacton_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                update_hospital_receipt_no();
                
                ########## update user hospital wallet
                
                ########## variable for hospital transactions
                $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                $department_id = get_opd_consultation_row_by_opid($opid)->department_id;
                $order_mode = 'OPD';
                $order_type = 'Service Cancellation Refund';
                $credit = 0;
                $debit = $result_row->total_refund_amt;
                $balance = $user_hosp_wallet - $result_row->total_refund_amt;
                $paid_amount = $result_row->total_refund_amt;
                $payment_mode = $post_data['payment_mode'];
                $remarks = @$post_data['remarks'];
                $hospital_controller = new HospitalController;
                $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$opid,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                #########################################################################################
                $hospital_controller->user_hospital_balance($payment_mode,$new_transacton_type="debit", $paid_amount);
                // $hospitsal_controller->user_hospital_wallet($balance);
                $row_id = $result_row->id;
                $row_timestamp = $result_row->timestamp;
                $other_url = "$row_id/opd-refund-receipt/$row_timestamp";
                //return redirect('opd/opd-consultation')->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
                return redirect()->back()->with(['success'=>'OPD Payment Refund Successfully Done.','other_url'=>$other_url]);
            }
            else
            {
                return redirect()->back()->with('success','Invalid transactions.');
            }
        }
    }
    function opd_refund_receipt(Request $request,$id,$timestamp)
    {
        $result_row = get_row_with_where_id_and_timestamp('opd_refunds',$id,$timestamp);
        $result = OPD_Consultation::where(['op_id'=>$result_row->opid_ipid])->first();
        $opd_services = OPD_Service::where(['receipt_no'=>$result_row->service_receipt_no])->first();
        $opd_service_carts = OPD_Service_cart::where(['uhid'=>$result->member_code,'opid'=>$result->op_id])->get();
        
        return view('opd/opd_refund_receipt',['result'=>$result,'opd_service_carts'=>$opd_service_carts,'opd_services'=>$opd_services,'result_row'=>$result_row,'opd_refund'=>$opd_refund]);
    }
    function get_opd_cancelled_bills(Request $request)
    {
        $post_data = $request->all();
        $services = DB::table('opd_services')->where(['uhid'=>$post_data['uhid'],'opid'=>$post_data['opid'],'cancellation_status'=>1])->get();
        // dd($services);
        $output = '
            <table class="table table-striped table-hover full-width" id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr. No	 </th>
                        <th> Bill Number</th>
                        <th> OPID </th>
                        <th> UHID </th>
                        <th> Total Charge </th>
                        <th> Discount Amt </th>
                        <th> Net Amount </th>
                        <th> Paid Amount </th>
                        <th> Created At </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                foreach($services as $service){
                    $service_paid_amount = (($service->paid_amt - $service->discount_amt)>0) ?  ($service->paid_amt - $service->discount_amt) : 0;
        $output .= '
                    <tr>
                        <td>'.$i++.'</td>
                        <td>'.$service->timestamp.'</td>
                        <td>'.$service->opid.'</td>
                        <td>'.$service->uhid.'</td>
                        <td>'.number_format($service->total_amt,2).'</td>
                        <td>'.number_format($service->discount_amt,2).'</td>
                        <td>'.number_format(($service->total_amt - $service->discount_amt),2).'</td>
                        <td>'.number_format($service_paid_amount,2).'</td>
                        <td>'.$service->created_at.'</td>
                    </tr>';
                }
        $output .= '
                </tbody>
            </table>
        ';
        echo $output;

    }
    function opd_bill(Request $request)
    {
        $page_data = array("page_title" => "OPD Bill", "page_url" => "opd/transaction/opd-bill",'store_url'=>'opd/transaction/opd-bill');
        $results = OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('opd/opd_bill',['results'=>$results,'page_data'=>$page_data]);
    }
    function patient_document_upload(Request $request)
    {
        $page_data = get_current_page_data();
        $results = OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('opd/patient_document_upload',['results'=>$results,'page_data'=>$page_data]);
    }
    function opd_bill_clearance(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $search_qry = OPD_Consultation::query();
            if($post_data['company_id']!=null)
            {
                $search_qry->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['opid']!=null)
            {
                $search_qry->where(['op_id'=>$post_data['opid']]);
                $results = $search_qry->select('bill_no','member_code','op_id','first_name','middle_name','last_name','department_id','company_id','created_at','id','timestamp','payable_amt','paid_amount','pending_amount','discount_amount')->where(['consultation_type'=>'internal'])->orderBy('id','DESC')->get();
                return view('opd/opd_bill_clearance',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
            }
            else
            {
                $results = $search_qry->select('bill_no','member_code','op_id','first_name','middle_name','last_name','department_id','company_id','created_at','id','timestamp','payable_amt','paid_amount','pending_amount','discount_amount')->whereBetween('created_at',[$from_date,$to_date])->where(['consultation_type'=>'internal'])->orderBy('id','DESC')->get();
            }
            $results = $search_qry->select('bill_no','member_code','op_id','first_name','middle_name','last_name','department_id','company_id','created_at','id','timestamp','payable_amt','paid_amount','pending_amount','discount_amount')->whereBetween('created_at',[$from_date,$to_date])->where(['consultation_type'=>'internal'])->orderBy('id','DESC')->get();
            return view('opd/opd_bill_clearance',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        
        return view('opd/opd_bill_clearance',['results'=>$results,'page_data'=>$page_data]);
    }
    function opd_clearance(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $search_qry = OPD_Consultation::query();
            if($post_data['company_id']!=null)
            {
                $search_qry->where(['company_id'=>$post_data['company_id']]);
            }
            $results = $search_qry->select('bill_no','member_code','op_id','first_name','middle_name','last_name','department_id','company_id','created_at','id','timestamp','payable_amt','paid_amount','pending_amount','discount_amount')->whereBetween('created_at',[$from_date,$to_date])->where(['consultation_type'=>'internal'])->orderBy('id','DESC')->get();
            return view('opd/opd_clearance',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        
        return view('opd/opd_clearance',['results'=>$results,'page_data'=>$page_data]);
    }
    function opd_receipt(Request $request, $opid="")
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $page_data['post_data'] = $post_data;
            $consult_qry = OPD_Consultation::query();
            $service_qry = OPD_Service::query();
            $package_qry = OpdPackage::query();
            $refund_qry = OPD_Refund::query();
            $dataOpid = $post_data['opid'];
            
            if($dataOpid != '')
            {
                $consult_qry->where(['op_id'=>$dataOpid]);
                $service_qry->where(['opid'=>$dataOpid]);
                $package_qry->where(['opid'=>$dataOpid]);
                $refund_qry->where(['opid_ipid'=>$dataOpid]);

            }
            if($post_data['receipt_no'] != '')
            {
                $consult_qry->where(['receipt_no'=>$post_data['receipt_no']]);
                $service_qry->where(['receipt_no'=>$post_data['receipt_no']]);
                $package_qry->where(['receipt_no'=>$post_data['receipt_no']]);
                $refund_qry->where(['receipt_no'=>$post_data['receipt_no']]);
            }
            $consult = $consult_qry->orderBy('id','DESC')->get()->toArray();
            $service = $service_qry->orderBy('id','DESC')->get()->toArray();
            $package = $package_qry->orderBy('id','DESC')->get()->toArray();
            $refund = $refund_qry->where(['status'=>3])->orderBy('id','DESC')->get()->toArray();
            $results = array_merge($consult,$service,$package,$refund);
        }
        else if($opid)
        {
            $consult_qry = OPD_Consultation::query();
            $service_qry = OPD_Service::query();
            $package_qry = OpdPackage::query();
            $refund_qry = OPD_Refund::query();
            $dataOpid = str_replace('_','/',$opid);
            
            if($dataOpid != '')
            {
                $consult_qry->where(['op_id'=>$dataOpid]);
                $service_qry->where(['opid'=>$dataOpid]);
                $package_qry->where(['opid'=>$dataOpid]);
                $refund_qry->where(['opid_ipid'=>$dataOpid]);

            }
            
            $consult = $consult_qry->orderBy('id','DESC')->get()->toArray();
            $service = $service_qry->orderBy('id','DESC')->get()->toArray();
            $package = $package_qry->orderBy('id','DESC')->get()->toArray();
            $refund = $refund_qry->where(['status'=>3])->orderBy('id','DESC')->get()->toArray();
            $results = array_merge($consult,$service,$package,$refund);
            // dd($results);
        }
        else
        {
            $results ='';
        }
        // dd($results);
        return view('opd/opd_receipt',['results'=>$results,'page_data'=>$page_data,'opid'=>$dataOpid]);
    }
    function opd_bill_cancellation(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->post())
        {
            $page_data['post_data'] = $post_data;
            $consult_qry = OPD_Consultation::query();
            $service_qry = OPD_Service::query();
            $package_qry = OpdPackage::query();
            if($post_data['opid'] != '')
            {
                $consult_qry->where(['op_id'=>$post_data['opid']]);
                $service_qry->where(['opid'=>$post_data['opid']]);
                $package_qry->where(['opid'=>$post_data['opid']]);

            }
            if($post_data['bill_no'] != '')
            {
                $consult_qry->where(['bill_no'=>$post_data['bill_no']]);
                $service_qry->where(['timestamp'=>$post_data['bill_no']]);
                $package_qry->where(['bill_no'=>$post_data['bill_no']]);
            }
            $consult = $consult_qry->orderBy('id','DESC')->first();
            $services = $service_qry->orderBy('id','DESC')->get();
            $packages = $package_qry->orderBy('id','DESC')->get();
        }
        else
        {   
            $results =''; $services = []; $packages = [];
        }
        return view('opd/opd_bill_cancellation',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'consult'=>$consult,'services'=>$services,'packages'=>$packages]);
    }
    function store_opd_bill_cancellation(Request $request)
    {
        if($post_data = $request->all())
        {
            
            if($request->bill_for=='opd_consultation')
            {
                $where_condition['id'] = $request->bill_id;
                $where_condition['bill_no'] = $request->bill_no;
                $column_names = array('op_id','member_code','company_id','department_id','id','bill_no');
                $query = get_row_with_where_condition_with_selected_column('opd_consultations',$where_condition,$column_names);

                $department_id = $query->department_id;
                $uhid = $query->member_code;
                $opid = $query->op_id;
                $company_id = $query->company_id;
                $bill_no = $query->bill_no;
            }
            if($request->bill_for=='opd_service')
            {
                $where_condition['id'] = $request->id;
                $where_condition['timestamp'] = $request->timestamp;
                $column_names = array('uhid','opid','company_id','id','timestamp');
                $query = get_row_with_where_condition_with_selected_column('opd_services',$where_condition,$column_names);
                $opd_conult_row = get_opd_consultations_selected_row_by_opid($query->opid);

                $department_id = $opd_conult_row->department_id;
                $uhid = $query->uhid;
                $opid = $query->opid;
                $company_id = $query->company_id;
                $bill_no = $query->timestamp;
            }
            if($request->bill_for=='opd_package')
            {
                $where_condition['id'] = $request->id;
                $where_condition['bill_no'] = $request->bill_no;
                $column_names = array('uhid','opid','company_id','department_id','id','bill_no');
                $query = get_row_with_where_condition_with_selected_column('opd_packages',$where_condition,$column_names);
                $department_id = $query->department_id;
                $uhid = $query->uhid;
                $opid = $query->opid;
                $company_id = $query->company_id;
                $bill_no = $query->bill_no;
            }
            $check_query = Admin_Bill_Cancellation::where(['bill_type'=>$request->bill_type,'bill_for'=>$request->bill_for,'opd_ipd_bill_id'=>$request->bill_id,'bill_no'=>$request->bill_no])->first();
            if($check_query==true)
            {
                if($check_query->status=='0')
                {
                    return redirect()->back()->with('error','This Bill Has Been Requested for Cancellation.');
                }
                if($check_query->status=='1')
                {
                    return redirect()->back()->with('error','This Bill Already Cancelled.');
                }
            }
            else if($check_query==false || $check_query->status=='2')
            {
                $db_ins = new Admin_Bill_Cancellation;
                $db_ins->cancellation_no = get_today_order_id('BILLCAN', 'admin_bill_cancellations');
                $db_ins->bill_type = $post_data['bill_type'];
                $db_ins->bill_for = $post_data['bill_for'];
                $db_ins->uhid = $uhid;
                $db_ins->opid_ipid = $opid;
                $db_ins->company_id = $company_id;
                $db_ins->department_id = $department_id;
                $db_ins->opd_ipd_bill_id = $query->id;
                $db_ins->bill_no = $bill_no;
                $db_ins->request_remarks = '';
                $db_ins->request_by_id = Auth()->User()->id;
                $db_ins->request_by_name = Auth()->User()->name;
                $db_ins->status = 0;
                $db_ins->save();
                return redirect()->back()->with('success','Bill Cancellation Request Send Successfully, Wait for Approval');
                
            }
            else
            {
                return redirect()->back()->with('error','Invalid Data for Cancellation');
            }
        }
    }
    function advance_receipt(Request $request)
    {
        $page_data = get_current_page_data();
        $results =OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('opd/advance_receipt',['results'=>$results,'page_data'=>$page_data]);
    }
    function advance_deposit(Request $request)
    {
        $page_data = get_current_page_data();
        $results =OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('opd/advance_deposit',['results'=>$results,'page_data'=>$page_data]);
    }
    function deposit_transfer(Request $request)
    {
        $page_data = get_current_page_data();
        $results =OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(15);
        return view('opd/deposit_transfer',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_opd_services(Request $request)
    {
        $data = $request->all(); 
        $output = '';
        $results = DB::table('opd_services')->where(['opid'=>$data['opid']])->get();
        $opd_packages = DB::table('opd_packages')->where(['opid'=>$data['opid'],'status'=>1])->get();
        $opd_conslt = $this->hospital_controller->get_opd_consultation_row($data['opid']);
        $consult_tds_amount = ($opd_conslt->consultation_fee * $opd_conslt->tds_percent)/100;
        $consult_write_off_amount = $opd_conslt->write_off_amount;
        $consult_fee_after_discount = $opd_conslt->consultation_fee;
        $consultUrl = url('opd/opd-consultation-detail/'.$opd_conslt->id.'/patientBill');
        // if(count($results)>0)
        // {
            $output .= '
                <span>Service Details</span>
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Bill No </th>
                        <th> Total Charge </th>
                        <th> Scheme Dist </th>
                        <th> Discount Amt </th>
                        <th> Write Off </th>
                        <th> TDS Amt </th>
                        <th> Total Charge </th>
                        <th> Paid Amount </th>
                        <th> Refund Amount </th>
                        <th> Balance Amount </th>
                        <th> Action </th>
                        
                    </tr>
                </thead>
                <tbody>
                <tr class="odd gradeX">
                        <td>1</td>
                        <td>'.$opd_conslt->bill_no.'</td>
                        <td align="right">'.round($opd_conslt->consultation_fee).'.00</td>
                        <td align="right">0.00</td>
                        <td align="right">'.$opd_conslt->fee_discount.'.00</td>
                        <td align="right">'.round($consult_write_off_amount).'.00</td>
                        <td align="right">'.round($consult_tds_amount).'.00</td>
                        <td align="right">'.round($opd_conslt->consultation_fee).'.00</td>
                        <td align="right">'.round($opd_conslt->paid_amount).'.00</td>
                        <td align="right">0.00</td>
                        <td align="right">'.round($opd_conslt->pending_amount).'.00</td>
                        <td align="right"><a href="'.$consultUrl.'" target="blank" class="btn btn-info m-r-20">  Print</a></td>
                    </tr>';
                $i=1;
                $discount_status = 0;
                $total_charge=$opd_conslt->consultation_fee; $total_paid=$opd_conslt->paid_amount; $total_refund=0; $total_due=$opd_conslt->pending_amount;
                $total_discount_amt = 0; $total_custome_discount = 0;
                
            // if(count($results)>0)
            if(true)
            {
                foreach($results as $result)
                {
                    $service_bill_detail = HospitalController::get_opd_service_bill_receipt_detail($result->id, $result->timestamp);
                    
                    $total_charge += $service_bill_detail['all_total_charge'] + $service_bill_detail['total_scheme_discount'];
                    $total_scheme_discount += $service_bill_detail['total_scheme_discount'];
                    $total_write_off_amount += $service_bill_detail['write_off_amount'];
                    $total_bill_tds_amount += $service_bill_detail['total_bill_tds_amount'];
                    $total_bill_amount_after_tds += $service_bill_detail['total_bill_amount_after_tds'];
                    $total_paid += $service_bill_detail['all_total_paid_amt'];
                    $total_refund += $service_bill_detail['all_total_refund'];
                    $total_custome_discount += $service_bill_detail['all_total_discount'];
                    $total_due += $service_bill_detail['all_total_outstanding_amount'];
                    if(@$result->discount_status==1)
                    {
                        $discount_status = 1;
                        $total_discount_amt += $service_bill_detail['all_total_discount'];
                    }
                    if(@$result->discount_status==2 && @$service_bill_detail['all_total_outstanding_amount']!=0)
                    {
                        $total_discount_amt += $service_bill_detail['all_total_discount'];
                        $discount_status = 2;
                    }
                    if($result->paid_amt>0)
                    {
                        $paid_amt = ($result->paid_amt);
                    }
                    $serviceUrl = url('opd/opd_service_print/'.$result->id);
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$result->timestamp.'</td>
                        <td align="right">'.round($service_bill_detail['all_total_charge'] + $service_bill_detail['total_scheme_discount']).'.00</td>
                        <td align="right">'.round($service_bill_detail['total_scheme_discount']).'.00</td>
                        <td align="right">'.round($service_bill_detail['all_total_discount']).'.00</td>
                        <td align="right">'.round($service_bill_detail['write_off_amount']).'.00</td>
                        <td align="right">'.round($service_bill_detail['total_bill_tds_amount']).'.00</td>
                        <td align="right">'.round($total_bill_amount_after_tds).'.00</td>
                        <td align="right">'.round($service_bill_detail['all_total_paid_amt']).'.00</td>
                        <td align="right">'.round($service_bill_detail['all_total_refund']).'.00</td>
                        <td align="right">'.round($service_bill_detail['all_total_outstanding_amount']).'.00</td>
                        <td align="right"><a href="'.$serviceUrl.'" target="blank" class="btn btn-info m-r-20">  Print</a></td>
                    </tr>';
                }
                ##########  opd packgae details
                foreach($opd_packages as $opd_package)
                {
                    
                    $opd_package_balance_amount = $opd_package->total_amt - $opd_package->discount_amount;
                    $opd_package_balance_amount_after_write_off = $opd_package_balance_amount - $opd_package->write_off_amount;
                    $opd_pakcage_tds_amount = ($opd_package_balance_amount_after_write_off * $opd_package->tds)/100;
                    $opd_package_balance_amount_after_tds = $opd_package_balance_amount_after_write_off - $opd_pakcage_tds_amount;
                    $package_outstanding_amount = $opd_package->total_amt - $opd_package->discount_amount - $opd_package->paid_amount - $opd_package->refund_amount - $opd_package->write_off_amount - $opd_pakcage_tds_amount;

                    $total_package_amount += $opd_package->total_amt;
                    $total_package_discount_amount += $opd_package->discount_amount;
                    $total_package_write_off_amt += $opd_package->write_off_amount;
                    $total_package_tds_amount += $opd_pakcage_tds_amount;
                    $total_package_balance_amount_after_tds_amount += $opd_package_balance_amount_after_tds;
                    $total_package_paid_amount += $opd_package->paid_amount;
                    $total_package_refund_amount += $opd_package->refund_amount;
                    $total_package_outstanding_amount += $package_outstanding_amount;
                    $output .= '
                        <tr class="odd gradeX">
                            <td>'.$i++.'</td>
                            <td>'.$opd_package->bill_no.'</td>
                            <td align="right">'.round($opd_package->total_amt).'.00</td>
                            <td align="right">0.00</td>
                            <td align="right">'.round($opd_package->discount_amount).'.00</td>
                            
                            <td align="right">'.round($opd_package->write_off_amount).'.00</td>
                            <td align="right">'.round($opd_pakcage_tds_amount).'.00</td>
                            <td align="right">'.round($opd_package_balance_amount_after_tds).'.00</td>
                            <td align="right">'.round($opd_package->paid_amount).'.00</td>
                            <td align="right">'.round($opd_package->refund_amount).'.00</td>
                            <td align="right">'.round($package_outstanding_amount).'.00</td>
                            
                        </tr>
                    ';
                }
                ##########  get only due amount and bll number
                $opd_bill_number_for_due_amount = array();
                $due_output = '
                    <table class="table table-striped table-hover full-width"
                id="example4">
                    <tbody>
                        <tr class="theade_tr_style">
                            <th style="color:white;">Bill Number</th>
                            <th style="color:white;">Due Amount</th>
                        </tr>
                ';
                if($opd_conslt->pending_amount!=0){
                $due_output .= '
                
                    <tr>
                        <input type="hidden" name="opd_due_bill_type_'.$opd_conslt->id.'" id="opd_due_bill_type_'.$opd_conslt->id.'" value="" />
                        <td><input type="radio" class="opd_checkbox_due_amount" name="opd_due_bill_id[]" value="'.$opd_conslt->id.'" data-due_amount="'.$opd_conslt->pending_amount.'" data-opd_due_bill_type="opd_consultation"> '.$opd_conslt->bill_no.'</td>
                        <td align="right">'.number_format($opd_conslt->pending_amount).'.00</td>
                    </tr>
                ';
                }
                foreach($results as $due_result)
                {
                    $service_bill_detail_for_due_amt = HospitalController::get_opd_service_bill_receipt_detail($due_result->id, $due_result->timestamp);
                    if($service_bill_detail_for_due_amt['all_total_outstanding_amount']!=0)
                    {
                        if($service_bill_detail_for_due_amt['discount_status']==1)
                        {
                            $desable_status = 'disabled';
                            $desable_msg = "<span style='color:#007d9e'>Discount go for Approval</span>";
                        }
                        else
                        {
                            $desable_status = '';
                            $desable_msg = '';
                        }
                        $due_output .= '
                            <tr>
                                <input type="hidden" name="opd_due_bill_type_'.$due_result->id.'" id="opd_due_bill_type_'.$due_result->id.'" value="" />
                                <td>
                                    <input type="radio" '.$desable_status.'
                                    class="opd_checkbox_due_amount" 
                                    name="opd_due_bill_id[]" 
                                    value="'.$due_result->id.'" 
                                    data-opd_due_bill_type="opd_service" 
                                    data-due_amount="'.($service_bill_detail_for_due_amt['all_total_outstanding_amount'] - $service_bill_detail_for_due_amt['all_total_discount']).'" 
                                    > '.$due_result->timestamp.'</td>
                                <td align="right">'.number_format($service_bill_detail_for_due_amt['all_total_outstanding_amount'] - $service_bill_detail_for_due_amt['all_total_discount']).'.00<br>'.$desable_msg.'</td>
                            </tr>
                        ';
                    }
                }
                foreach($opd_packages as $due_package)
                {
                    $package_outstanding_amount = $due_package->total_amt - $due_package->discount_amount - $due_package->paid_amount - $due_package->refund_amount;
                    if($package_outstanding_amount!=0)
                    {
                        $due_output .= '
                            <tr>
                                <input type="hidden" name="opd_due_bill_type_'.$due_package->id.'" id="opd_due_bill_type_'.$due_package->id.'" value="" />
                                <td><input type="radio" class="opd_checkbox_due_amount" name="opd_due_bill_id[]" value="'.$due_package->id.'" data-due_amount="'.$package_outstanding_amount.'" data-opd_due_bill_type="opd_package"> '.$opd_package->bill_no.'</td>
                                <td align="right">'.number_format($package_outstanding_amount).'.00</td>
                            </tr>
                        ';
                    }
                }
                $due_output .= '
                    </tbody>
                </table>
                ';
            }
            
            // echo $due_output; die();
                $output .= '
                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                        <td></td>
                        <td>Total</td>
                        <td align="right">'.round($total_charge + $total_package_amount).'.00</td>
                        <td align="right">'.round($total_scheme_discount).'.00</td>
                        <td align="right">'.round($total_custome_discount + $total_package_discount_amount).'.00</td>
                        <td align="right">'.round($total_write_off_amount + $total_package_write_off_amt + $consult_write_off_amount).'.00</td>
                        <td align="right">'.round($total_bill_tds_amount + $total_package_tds_amount + $consult_tds_amount).'.00</td>
                        <td align="right">'.round($consult_fee_after_discount + $total_bill_amount_after_tds + $total_package_balance_amount_after_tds_amount).'.00</td>
                        <td align="right">'.round($total_paid + $total_package_paid_amount - ($total_write_off_amount + $total_package_write_off_amt + $consult_write_off_amount) - ($total_bill_tds_amount + $total_package_tds_amount + $consult_tds_amount)).'.00</td>
                        
                        <td align="right">'.round($total_refund + $total_package_refund_amount).'.00</td>
                        <td align="right">'.round($total_due + $total_package_outstanding_amount).'.00</td>
                    </tr>'
                    ;
                $output .= '
                </tbody>
            </table>';
            $response = [
                'due_output' =>$due_output,
                'data' => $output,
                'due_amt'=>round(@$total_due + $total_package_outstanding_amount),
                'discount_amt'=>round(@$total_discount_amt),
                'refund_amount'=>round(@$total_refund),
                'discount_status'=>round(@$discount_status),
                'payable_amount'=>round(($total_due + $total_package_outstanding_amount) - $total_discount_amt),
            ];
            return json_encode($response);
    }
    function get_cancel_opd_service_cart_by_opid(Request $request)
    {
        $data = $request->all(); 
        $output = '';
        $opd_services = DB::table('opd_services')->where(['opid'=>$data['opid']])->get();
        $opd_packages = DB::table('opd_packages')->where(['opid'=>$data['opid'],'status'=>3])->get();
        $results = DB::table('opd_service_carts')->where(['opid'=>$data['opid'],'status'=>3])->where('cancellation_date','!=',NULL)->get();
        $opd_refunds = DB::table('opd_refunds')->where(['opid_ipid'=>$data['opid']])->get();
        // if(count($results)>0)
        if(true)
        {
            $output .= '
                <span>Cancel Service Details</span>
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Receipt No	 </th>
                        <th> Total Charge </th>
                        <th> Discount Amount </th>
                        <th> Refund Amount </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                $total_charge=0; $total_paid=0; $refund_paid_amt = 0;   
                $total_bill_amount = 0; $total_bill_paid_amount = 0;
                if($opd_services)
                {
                    foreach($opd_services as $opd_service){
                    $output .= '<input type="hidden" name="service_receipt_no[]" value="'.$opd_service->receipt_no.'">';
                        $total_bill_amount += $opd_service->total_amt;
                        $total_bill_paid_amount += $opd_service->paid_amt - $opd_service->net_discount_amount;
                        $results = DB::table('opd_service_carts')->where(['opid'=>$data['opid'],'receipt_no'=>$opd_service->receipt_no])->where('cancellation_date','!=',NULL)->get();
                        
                        foreach($results as $result){
                        $service_refund_amount = round($result->opd_service_charge-$result->net_discount_amount);
                        $total_cancel_service_charge += round($result->opd_service_charge);
                        $total_cancel_service_discount += round($result->net_discount_amount);
                        $total_refund_amount += $service_refund_amount;
                        


                    $output .= '
                        <tr class="odd gradeX">
                            <input type="hidden" name="cart_service_order_id[]" value="'.$result->cancellation_order_id.'">
                            <td>'.$i++.'</td>
                            <td>'.$result->cancellation_order_id.'</td>
                            <td align="right">'.round($result->opd_service_charge).'.00</td>
                            <td align="right">'.round($result->net_discount_amount).'.00</td>
                            <td>0</td>
                        </tr>';
                    } }
                }
                if($opd_packages)
                {
                    foreach($opd_packages as $opd_package)
                    {
                        $total_cancel_service_charge += round($opd_package->paid_amount);
                        $total_cancel_service_discount += round($opd_package->discount_amount);
                        $output .= '
                        <tr class="odd gradeX">
                            <input type="hidden" name="cart_service_order_id[]" value="'.$opd_package->id.'">
                            <td>'.$i++.'</td>
                            <td>'.$opd_package->cancellation_receipt_no.'</td>
                            <td align="right">'.round($opd_package->paid_amount).'.00</td>
                            <td align="right">'.round($opd_package->discount_amount).'.00</td>
                            <td>0</td>
                        </tr>';
                    }
                }
                // cancel service refund request
                
                $reuest_flag_status = 0;
                $refund_request_output = '
                    <table class="table table-striped table-hover full-width">
                        <tbody>
                            <tr class="theade_tr_style">
                                <th style="color:white;">Bill Number</th>
                                <th style="color:white;">Refund Request Amount</th>
                            </tr>
                ';
                if($opd_services)
                {
                    foreach($opd_services as $opd_serivce_refund)
                    {
                        
                        $check_opd_refunds = DB::table('opd_refunds')->where(['opid_ipid'=>$data['opid'],'service_receipt_no'=>$opd_serivce_refund->receipt_no])->where('status','!=',2)->get();
                        ;
                        // $cancel_order = explode(', ',$check_opd_refund->cart_service_order_id);
                    
                        $service_carts = DB::table('opd_service_carts')->where(['opid'=>$data['opid'],'receipt_no'=>$opd_serivce_refund->receipt_no,'refund_status'=>'0'])->where('cancellation_date','!=',NULL)->get();
                        $total_bill_refund_amount = 0; $all_cancel_order_id = [];
                        foreach($service_carts as $service_cart)
                        {
                            $refund_cancel_order_no = [];
                            foreach($check_opd_refunds as $check_opd_refund)
                            {
                                $refund_cancel_order_id = explode(', ',$check_opd_refund->cart_service_order_id);
                                // print_r($refund_cancel_orders);
                                for($rco=0; $rco<count($refund_cancel_order_id); $rco++)
                                {
                                    $refund_cancel_order_no[] = $refund_cancel_order_id[$rco];
                                }
                            }
                            if(in_array($service_cart->cancellation_order_id, $refund_cancel_order_no))
                            {

                            }
                            else
                            {
                                $total_bill_refund_amount += $service_cart->opd_service_charge - $service_cart->net_discount_amount;
                                $all_cancel_order_id[] = $service_cart->cancellation_order_id;
                            }
                        }
                        if($total_bill_refund_amount != 0){
                            $reuest_flag_status = 1;
                            $refund_request_output .= '
                            <tr>
                                <input type="hidden" name="opd_refund_status" id="opd_refund_status" value="refund_request" />
                                <input type="hidden" name="service_mode" id="service_mode" value="service" />
                                <input type="hidden" name="cancel_order_id" id="cancel_order_id" class="cancel_order_id" value="" />
                                <input type="hidden" name="refund_request_amount" class="refund_request_amount"  id="refund_request_amount"  value="" />
                                <td><input type="radio" id="refund_request_id" class="refund_request_id" name="refund_request_id[]" value="'.$opd_serivce_refund->id.'" data-refund_request_amount="'.$total_bill_refund_amount.'" data-cancel_order_id="'.implode(", ",$all_cancel_order_id).'"> '.$opd_serivce_refund->timestamp.'</td>

                                <td align="right">'.number_format($total_bill_refund_amount).'.00</td>
                            </tr>
                    ';
                    } }
                }
                
                if($opd_packages)
                {
                    foreach($opd_packages as $opd_package)
                    {
                        $check_opd_package_refunds = DB::table('opd_refunds')->where(['opid_ipid'=>$data['opid'],'service_receipt_no'=>$opd_package->receipt_no,'service_mode'=>'package'])->where('status','!=',2)->first();
                        if($check_opd_package_refunds==false)
                        {
                            $reuest_flag_status = 1;
                            $package_refund_amount = $opd_package->paid_amount;
                            $refund_request_output .= '
                            <tr>
                                <input type="hidden" name="opd_refund_status" id="opd_refund_status" value="refund_request" />
                                <input type="hidden" name="service_mode" id="service_mode" value="package" />
                                <input type="hidden" name="cancel_order_id" id="cancel_order_id" class="cancel_order_id" value="" />
                                <input type="hidden" name="refund_request_amount" class="refund_request_amount"  id="refund_request_amount"  value="" />
                                <td><input type="radio" id="refund_request_id" class="refund_request_id" name="refund_request_id[]" value="'.$opd_package->id.'" data-refund_request_amount="'.$opd_package->paid_amount.'" data-cancel_order_id=""> '.$opd_package->receipt_no.'</td>
                                <td align="right">'.number_format($opd_package->paid_amount).'.00</td>
                            </tr>
                            ';
                        }
                    }
                }
                $refund_request_output .= '
                        </tbody>
                    </table>';
                // calculate refund amount
                // $net_amount_for_refund =  $total_bill_amount-$total_cancel_service_discount;//4750-875= 3875
                // $balace_amount_for_refund = $net_amount_for_refund-$total_bill_paid_amount;//3875-3900 = -25
                // $net_refund_amount = -$total_refund_amount; //$balace_amount_for_refund-$total_cancel_service_charge;//-25-3150= -3175
                if(@$opd_refunds)
                {
                    $net_refund_amount = 0;
                    foreach($opd_refunds as $opd_refund)
                    {
                        $refund_status = '';
                        if($opd_refund->status==0)
                        {
                            $refund_status = 'Pending';
                        }
                        if($opd_refund->status==1)
                        {
                            $refund_status = 'Approved';
                            $net_refund_amount += $opd_refund->total_refund_amt;
                        }
                        if($opd_refund->status==2)
                        {
                            $refund_status = 'Reject';
                        }
                        if($opd_refund->status==3)
                        {
                            $refund_paid_amt = $opd_refund->total_refund_amt;
                            $refund_status = 'Paid';
                        }
                        $output .= '
                        <tr class="odd gradeX">
                            <td>'.$i++.'</td>
                            <td>'.@$opd_refund->receipt_no.'</td>
                            <td>0.00</td>
                            <td>0.00</td>
                            <td>'.@$opd_refund->total_refund_amt.' ('.$refund_status.')</td>
                            
                        </tr>';
                    }                    
                }
                $output .= '
                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                        <td></td>
                        <td>Total</td>
                        <td align="right">'.number_format($total_cancel_service_charge,2).'</td>
                        <td align="right">'.number_format($total_cancel_service_discount,2).'</td>
                        <td>'.$refund_paid_amt.'</td>
                    </tr>'

                    ;
                $output .= '
                </tbody>
            </table>';
            $response = [
                'data' => @$output,
                'total_charge' => $net_refund_amount,
                'total_paid' => @$total_paid,
                'refund_request_output'=>$refund_request_output,
                'reuest_flag_status' => $reuest_flag_status,
            ];
            return json_encode($response);
            // echo $output;
        }
    }
    function get_opd_payment_details_by_opid(Request $request)
    {
        $data = $request->all(); 
        $output = '';
        $results = DB::table('opd_transactions')->where(['opid'=>$data['opid']])->get();
        if(count($results)>0)
        {
            $output .= '
                <span>Payment Details</span>
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No</th>
                        <th> Date</th>
                        <th> Receipt No	</th>
                        <th> Total Charge</th>
                        <th> Discount</th>
                        <th> Paid Amount</th>
                        <th> Refund Amount</th>
                    </tr>
                </thead>
                <tbody>
                ';
                $i=1;
                foreach($results as $result){
                if($result->reason=='Add Balance'){
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$result->created_at.'</td>
                        <td>'.$result->receipt_no.'</td>
                        <td>'.$result->credit_amount.'</td>
                        <td>'.$result->discount_amt.'</td>
                        <td>0</td>
                        <td>0</td>
                       
                    </tr>';
                } }
                $output .= '
                </tbody>
            </table>';
            $response = [
                'data' => $output,
            ];
            return json_encode($response);
        }
    }
    function get_opd_cart_list(Request $request)
    {
        $data = $request->all(); 
        $output = '';
        $opd_services = DB::table('opd_services')->where(['opid'=>$data['opid'],'uhid'=>$data['uhid']])->get();
        if(count($opd_services)>0)
        {
            $output .= '
            <form method="post" action="transaction/opd-service-discount">
                <input type="hidden" name="_token" value="'.csrf_token().'" />
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th nowrap> Sr No	 </th>
                        <th nowrap> Bill No </th>
                        <th nowrap> Receipt No	 </th>
                        <th nowrap> UHID </th>
                        <th nowrap> OPID	 </th>
                        <th nowrap> Total Charge</th>
                        <th nowrap> Paid Amt</th>
                        <th nowrap> Discount % </th>
                        <th nowrap> Discount ₹ </th>
                        <th nowrap> Balance Amt</th>
                        <th nowrap> Status</th>
                    </tr>
                </thead>
                <tbody>';
                $i=0; $j=1;
                $net_total_amt = 0; $total_due_amt = 0;
                $total_cart_service = 0;
                foreach($opd_services as $opd_serivce){
                    $receipt_no = ($opd_serivce->paid_amt>0) ? $opd_serivce->receipt_no : '';
                    if($opd_serivce->total_charge == ($opd_serivce->paid_amt + $opd_serivce->net_discount_amount))
                     {
                        $checkboxStatus = 'disabled';
                        $discountPercent = number_format($opd_serivce->discount_percent).'%';
                        $discountAmt = number_format($opd_serivce->net_discount_amount).'.00';
                    }
                    else
                    {
                        $discountStatus = '';
                        if($opd_serivce->discount_status==0)
                        {
                            $discountStatus = 'Not Applied';
                            $checkboxStatus = '';
                        }
                        else
                        {
                            $checkboxStatus = 'disabled';
                            if($opd_serivce->discount_status==1)
                            {
                                $discountStatus = 'Go For Approval';
                            }
                            if($opd_serivce->discount_status==2)
                            {
                                $discountStatus = 'Discount Approved';
                            }
                        }
                        
                        $discountPercent = '<input type="text" name="discountPercent_'.$opd_serivce->id.'" id="discountPercent_'.$i.'" class="form-control allow_only_mobile_number opdDiscountPercent" readonly data-currentOpdServiceRow="'.$i.'" value="'.$opd_serivce->discount_percent.'%">';

                        $discountAmt ='<input type="text" name="discountAmount_'.$opd_serivce->id.'" id="discountAmount_'.$i.'" class="form-control allow_only_mobile_number opdDiscountAmount" readonly data-currentOpdServiceRow="'.$i.'" value="'.$opd_serivce->net_discount_amount.'">';
                    }
                    $output .= '
                        <input type="hidden" name="totalSeviceCharge_'.$i.'" id="totalSeviceCharge_'.$i.'" value="'.$opd_serivce->total_charge.'">
                        <input type="hidden" name="totalPaidAmount_'.$i.'" id="totalPaidAmount_'.$i.'" value="'.$opd_serivce->paid_amt.'">
                        <input type="hidden" name="opd_service_receipt_no[]" value="'.$opd_serivce->receipt_no.'">
                        <input type="hidden" name="opid" value="'.$data['opid'].'">
                        <input type="hidden" name="uhid" value="'.$data['uhid'].'">
                    ';
                    $output .= '
                        <tr class="odd gradeX">
                            <td>
                                '.$j++.'
                                <input type="checkbox" name="opd_service_row[]" '.$checkboxStatus.' value="'.$opd_serivce->id.'" class="opdServiceDiscountRow" data-currentOpdServiceRow="'.$i.'">
                            </td>
                            <td>'.$opd_serivce->timestamp.$opd_serivce->id.'</td>
                            <td>'.$receipt_no.'</td>
                            <td>'.$opd_serivce->uhid.'</td>
                            <td>'.$opd_serivce->opid.'</td>
                            <td><strong style="float:right;">'.$opd_serivce->total_charge.'.00</strong></td>
                            <td><strong style="float:right;">'.number_format($opd_serivce->paid_amt).'.00</strong></td>
                            <td><strong style="float:right;">'.$discountPercent.'</strong></td>
                            <td><strong style="float:right;">'.$discountAmt.'</strong></td>
                            <td><strong style="float:right;">'.number_format($opd_serivce->total_charge - ($opd_serivce->paid_amt + $opd_serivce->net_discount_amount)).'.00</strong></td>
                            <td nowrap><strong>'.$discountStatus.'</strong></td>
                        </tr>
                    ';
                    $i++;
                }
                    $output .= '
                    </tbody>
                </table>
                <br><br>
                <div class="card card-box">
                    <div class="card-body" id="bar-parent10">     
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Requested By </label>
                            <div class="col-lg-2 col-md-2">
                                '.get_active_users_with_select_option().'
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                            <div class="col-lg-6 col-md-6">
                            <input type="text" class="form-control" id="remarks" required  name="remarks" placeholder="Remarks" >
                            </div>
                            
                        </div> 
                        <div class="form-group row">
                            <div class="col-lg-10 col-md-10"></div>
                            <div class="col-lg-2 col-md-2">
                                <button type="submit" class="btn btn-info m-r-20">Save</button>
                                <button type="reset" class="btn btn-default">Reset</button>
                            </div>
                        </div> 
                    </div>
                </div>
            </form>
            ';
            $response = [
                'data' => $output,
            ];
            return json_encode($response);
        }

    }
    function old_get_opd_cart_list(Request $request)
    {
        $data = $request->all(); 
        $output = '';
        $opd_services = DB::table('opd_services')->where(['opid'=>$data['opid'],'uhid'=>$data['uhid'],'discount_status'=>0])->get();
        if(count($opd_services)>0)
        {
            $output .= '
            <form method="post" action="transaction/opd-service-discount">
                <input type="hidden" name="_token" value="'.csrf_token().'" />
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> Procedure Name		 </th>
                        <th> Total Charge </th>
                        <th> Discount Type	 </th>
                        <th> Discount Value  </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                $net_total_amt = 0; $total_due_amt = 0;
                $total_cart_service = 0;
                foreach($opd_services as $opd_serivce){
                    $output .= '
                        <input type="hidden" name="opd_service_receipt_no[]" value="'.$opd_serivce->receipt_no.'">
                        <input type="hidden" name="opid" value="'.$data['opid'].'">
                        <input type="hidden" name="uhid" value="'.$data['uhid'].'">
                    ';
                    $total_due_amt += $opd_serivce->balance_amt;
                    $results = DB::table('opd_service_carts')->where(['receipt_no'=>$opd_serivce->receipt_no,'uhid'=>$data['uhid'],'opid'=>$data['opid'],'status'=>1])->get();
                    foreach($results as $result){
                        $total_cart_service = $i;
                    $net_total_amt += $result->opd_service_charge;
                    if($opd_serivce->balance_amt==0)
                    {
                        $desable_status = 'disabled';
                    }
                    else
                    {
                        $desable_status = '';
                    }
                    $output .= '
                        <tr class="odd gradeX">
                            <td><input type="checkbox" name="opd_service_cart_order_id_'.$i.'" '.$desable_status.' value="'.$result->order_id.'"></td>
                            <td>'.@get_service_master_code($result->service_master_id)->service_name.'</td>
                            <td>'.$result->opd_service_charge.'</td>
                            <td>
                                <select class="form-control" '.$desable_status.' name="discount_type_'.$i.'">
                                    <option value="percent">Percent</option>
                                    <option value="fixed">Fixed</option>
                                </select>
                            </td>
                            <td><input type="text" name="discount_type_amt_'.$i.'" class="form-control" '.$desable_status.' value="0"></td>
                        </tr>';
                    $i++;
                    } 
                }
                    $output .= '
                    </tbody>
                </table>
                <br><br>
                <div class="card card-box">
                    <div class="card-body" id="bar-parent10">     
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Total Amount</label>
                            <div class="col-lg-2 col-md-2">
                            <input type="hidden" name="total_cart_service" value="'.$total_cart_service.'">
                            <input type="text" class="form-control" id="opd_total_amount"  name="opd_total_amount" placeholder="Pan Number"  value="'.$net_total_amt.'" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Scheme Amount</label>
                            <div class="col-lg-2 col-md-2">
                            <input type="text" class="form-control" id="scheme_amount"  name="scheme_amount" placeholder="Scheme Amount"  value="0" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Discountable Amount </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" id="opd_discountable_amt" name="opd_discountable_amt" placeholder="Discountable Amount" value="'.$total_due_amt.'" readonly>
                            </div>
                        </div> 
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Manual Discount(%)</label>
                            <div class="col-lg-2 col-md-2">
                            <input type="text" class="form-control" id="opd_discount_percent"  name="opd_discount_percent" placeholder="0.00">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Manual Discount(Rs)</label>
                            <div class="col-lg-2 col-md-2">
                            <input type="text" class="form-control" id="opd_discount_fixed"  name="opd_discount_fixed" placeholder="0.00" >
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Requested By </label>
                            <div class="col-lg-2 col-md-2">
                                '.get_active_users_with_select_option().'
                            </div>
                        </div> 
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                            <div class="col-lg-7 col-md-7">
                            <input type="text" class="form-control" id="remarks" required  name="remarks" placeholder="Remarks" >
                            </div>
                            <div class="col-lg-2 col-md-2">
                                <button type="submit" class="btn btn-info m-r-20">Save</button>
                                <button type="reset" class="btn btn-default">Reset</button>
                            </div>
                        </div> 
                    </div>
                </div>
            </form>
            ';
            $response = [
                'data' => $output,
            ];
            return json_encode($response);
        }

    }
    function store_opd_payments(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'uhid'  => 'required',
                'opid'  => 'required',
                'pay_amt'  => 'required|integer',
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                
                if(count($post_data['opd_due_bill_id'])==1)
                {
                    $uhid = $post_data['uhid'];
                    $opid = $post_data['opid'];
                    ##########  get balance amount by opd consultation table
                    $opd_conslt = $this->hospital_controller->get_opd_consultation_row($post_data['opid']);
                    $opd_wallet_balance = @$opd_conslt->opd_wallet_balance;
                    $opd_balance = trim(@$opd_conslt->opd_wallet_balance, "-") - $post_data['pay_amt'];
                    ##########  get opd bill details
                    for($i=0; $i<count($post_data['opd_due_bill_id']); $i++)
                    {
                        $due_bill_id = $post_data['opd_due_bill_id'][$i];
                        $total_due_amount = 0; $opd_consult_tds_on_due_amt=0;
                        if($post_data['opd_due_bill_type_'.$due_bill_id]=='opd_consultation')
                        {
                            $opd_consult_qry = DB::table('opd_consultations')->where(['id'=>$due_bill_id])->first();
                            if($opd_consult_qry)
                            {
                                $total_due_amount = $opd_consult_qry->payable_amt - $post_data['write_off_amount'];
                                $opd_consult_tds_on_due_amt = ($total_due_amount * $post_data['tds'])/100;
                                $total_due_amount = round($total_due_amount - $opd_consult_tds_on_due_amt);

                                $cont_up['paid_amount'] = $opd_consult_qry->payable_amt;
                                $cont_up['pending_amount'] = 0;
                                $cont_up['write_off_amount'] = $post_data['write_off_amount'];
                                $cont_up['tds_percent'] = $post_data['tds'];
                                DB::table('opd_consultations')->where(['id'=>$due_bill_id])->update($cont_up);
                            }
                        }
                         ##########  opd service bill settlement
                        if($post_data['opd_due_bill_type_'.$due_bill_id]=='opd_service')
                        {
                            $opd_service = DB::table('opd_services')->where(['id'=>$due_bill_id])->first();
                            $opd_service_bill_detail = HospitalController::get_opd_service_bill_receipt_detail($opd_service->id, $opd_service->timestamp);
                            $opd_service_due_amount = $opd_service_bill_detail['all_total_outstanding_amount'] - $opd_service_bill_detail['all_total_discount'] - $post_data['write_off_amount'];
                            $opd_bill_no = $opd_service->timestamp;
                            $opd_service_tds_on_due_amt = ($opd_service_due_amount * $post_data['tds'])/100;
                            $total_due_amount = round($opd_service_due_amount - $opd_service_tds_on_due_amt);
                            $service_up['paid_amt'] = $opd_service->total_charge;
                            $service_up['balance_amt'] = 0;
                            $service_up['settlement_status'] = 1;
                            $service_up['write_off_amount'] = @$post_data['write_off_amount'];
                            $service_up['tds'] = @$post_data['tds'];
                            OPD_Service::where(['id'=>$due_bill_id])->update($service_up);
                        }
                        ##########  opd package bill settlement
                        if($post_data['opd_due_bill_type_'.$due_bill_id]=='opd_package')
                        {
                            $opd_package = DB::table('opd_packages')->where(['id'=>$due_bill_id])->first();
                            $opd_package_bill_detail = HospitalController::get_opd_package_bill_details($due_bill_id);
                        
                            $opd_package_due_amt = $opd_package_bill_detail['all_total_outstanding_amount'] -  @$post_data['write_off_amount'];
                            $opd_package_tds_on_due_amt = ($opd_package_due_amt * $post_data['tds'])/100;
                            $total_due_amount = round($opd_package_due_amt - $opd_package_tds_on_due_amt);
                            $opd_bill_no = $opd_package_bill_detail['bill_no'];
                            $package_up['paid_amount'] = $total_due_amount;
                            $package_up['write_off_amount'] = @$post_data['write_off_amount'];
                            $package_up['tds'] = @$post_data['tds'];
                            DB::table('opd_packages')->where(['id'=>$due_bill_id])->update($package_up);
                        }
                        ##########  if write of amount is less then 0 then make write off transaction
                        if($post_data['bill_clarance_status']=='success')
                        {
                            $data['module'] = 'OPD';
                            $data['opid_ipid'] = $opid;
                            $data['uhid'] = $uhid;
                            $data['company_id'] = $opd_conslt->company_id;
                            $data['write_off_amt'] = $post_data['write_off_amount'];
                            $data['out_standing_amount'] = $ipd_bill_transaction_detail['totalDueAmount'];
                            $data['payment_receive'] = $total_due_amount;
                            $data['tds_percent'] = $post_data['tds'];
                            $data['tds_amount'] = $opd_consult_tds_on_due_amt;
                            $data['bill_clarance_status'] = $post_data['bill_clarance_status'];
                            HospitalController::store_hospital_write_off($data);
                        }
                        if($opd_service==true || $opd_package==true || $opd_consult_qry==true)
                        {
                            ##########  insert data in opd transaction table
                            if($total_due_amount > 0)
                            {
                                $recpt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                            }
                            else
                            {
                                $recpt_no = get_today_order_id('OPD/REC/NO', 'hospital_transactions');
                            }
                            $order_receipt_no = $recpt_no;
                            $transaction_type = 'credit';
                            $transaction_id = $opd_bill_no;//'TXN'.time().Auth()->User()->id;
                            $reason = 'OPD Payment';
                            $credit_amount = $total_due_amount;
                            $debit_amount = 0;
                            $remarks = $post_data['remarks'];
                            $paid_amount = $total_due_amount;
                            $payment_mode = $post_data['payment_mode']  ;
                            $bank_id = $post_data['bank_id'];
                            $cheque_date = $post_data['cheque_date'];
                            $check_number = $post_data['check_number'];
                            $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                            $online_card_number = $post_data['online_card_number'];
                            $online_bank_id = $post_data['online_bank_id'];
                            $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                            // insert data into mediclaim_payment_receive table
                            // if($post_data['mediclaim_status']==1)
                            // {
                            //     $insMed = new Mediclaim_payment_receive;
                            //     $insMed->submit_no = get_today_order_id('PAYREC', 'mediclaim_payment_receives');
                            //     $insMed->ipid = $opid;
                            //     $insMed->uhid = $uhid;
                            //     $insMed->tracker_id = $order_receipt_no;
                            //     $insMed->file_subbmittion_id = $file_cart->file_sumission_cart_id;
                            //     $insMed->company_id = $ipd_consult->company_id;
                            //     $insMed->payment_date = date("Y-m-d", strtotime($post_data['payment_date']));
                            //     $insMed->claim_amount = $file_cart->estimate_amount;
                            //     $insMed->patient_paid_amount = $ipd_bill_transactions['totalPaidAmount'] - $ipd_bill_transactions['totalRefundAmount'];
                            //     $insMed->payment_amount = $payment_amount;
                            //     $insMed->tds_percent = $post_data['tds_percent'];
                            //     $insMed->tds_amount = $tds_amount;
                            //     $insMed->deducation_amount = $deducation_amount;
                            //     $insMed->payment_mode = $post_data['payment_mode'];
                            //     $insMed->bank_id = $post_data['bank_id'];
                            //     $insMed->cheque_date = $post_data['cheque_date'];
                            //     $insMed->check_number = $post_data['check_number'];
                            //     $insMed->online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                            //     $insMed->online_card_number = $post_data['online_card_number'];
                            //     $insMed->online_bank_id = $post_data['online_bank_id'];
                            //     $insMed->online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                            //     $insMed->upi_number = $post_data['upi_number'];
                            //     $insMed->created_by_id = Auth()->User()->id;
                            //     $insMed->created_by_name = Auth()->User()->name;
                            //     $insMed->center_code = Auth()->User()->center_code;
                            //     $insMed->time_stamp = time();
                            //     $insMed->status = 1;
                            //     $insMed->save();
                            // }
                            HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$transaction_id);
                            if($total_due_amount > 0)
                            {
                                update_hospital_receipt_no();
                            }
                            ##########  insert data in hospital transaction table
                            $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                            $department_id = $opd_conslt->department_id;
                            $order_mode = $this->order_mode;
                            $order_type = 'OPD Payment';
                            $transacton_type = 'credit';
                            $credit = $total_due_amount;
                            $debit = 0;
                            $balance = $user_hosp_wallet + $total_due_amount;
                            $payment_mode = $post_data['payment_mode'];
                            $remarks = $post_data['remarks'];
                            $hospital_controller = new HospitalController;
                            $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$opid,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks,$opd_bill_no);
                            $hospital_controller->user_hospital_balance($payment_mode, $new_transacton_type="credit", $paid_amount);
                            // $hospital_controller->user_hospital_wallet($balance);
                            $opd_wlt_up['opd_wallet_balance'] = $opd_balance;
                            $this->update_opd_wallet($opid,$opd_wlt_up);
                            
                            $other_url = 'opd-payment-receipt/'.str_replace('/','_',$order_receipt_no);
                            // return redirect()->back()->with('success','OPD Payment Successfully Done.');
                            return $response = [
                                'status' => 200,
                                'msg'=> 'OPD Payment Successfully Done.',
                                'msg_code'=>"success",
                                'other_url'=>$other_url,
                            ];
                        }
                    }
                }
                else
                {
                    return $response = [
                        'status' => 202,
                        'msg'=> 'Please Select Bill, No Bill Selected Yet.',
                        'msg_code'=>"error"
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect('opd/opd-payments')->with([$transaction_qry['msg_code']=>$transaction_qry['msg'], 'other_url'=>$transaction_qry['other_url']]);
            }
            if($transaction_qry['status']==201)
            {
                return redirect('opd/opd-payments')->with([$transaction_qry['msg_code']=>$transaction_qry['msg']]);
            }
        }
    }
    function old_store_opd_payments(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'uhid'  => 'required',
                'opid'  => 'required',
                'pay_amt'  => 'required|integer',
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
            
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                $uhid = $post_data['uhid'];
                $opid = $post_data['opid'];
                ##########  get balance amount by opd consultation table
                $opd_conslt = $this->hospital_controller->get_opd_consultation_row($post_data['opid']);
                $opd_wallet_balance = @$opd_conslt->opd_wallet_balance;
                $opd_balance = trim(@$opd_conslt->opd_wallet_balance, "-") - $post_data['pay_amt'];
                 ##########  get opd bill details
                $page_data['opd_bill_details'] = HospitalController::get_opd_bill_details_by_opid_uhid($opd_conslt->op_id,$opd_conslt->member_code);
                $opdWalletAmt =  trim(@$opd_conslt->opd_wallet_balance, "-");
                if(round($page_data['opd_bill_details']['all_total_outstanding_amount'])==$post_data['pay_amt'] || $opdWalletAmt==$post_data['pay_amt'])
                // if(round($page_data['opd_bill_details']['all_total_outstanding_amount'])==$post_data['pay_amt'])
                {
                    
                    ##########  check opd consultation fee is pending or not
                    if($opd_conslt->pending_amount==0)
                    {
                        #####   if pending amount is 0 then don't update anything.
                    }
                    else
                    {
                        #####   if opd consultation amount is pending then update amount & opd consultation wallet balance.
                        $cont_up['paid_amount'] = $opd_conslt->payable_amt;
                        $cont_up['pending_amount'] = 0;
                        OPD_Consultation::where(['op_id'=>$opd_conslt->op_id])->update($cont_up);
                    }
                    ##########  get opd service result by opid
                    $opd_services = $this->get_service_result_by_opid($opid);
                    foreach($opd_services as $opd_service)
                    {
                        $service_up['paid_amt'] = $opd_service->total_charge;
                        $service_up['balance_amt'] = 0;
                        $service_up['settlement_status'] = 1;
                        OPD_Service::where(['id'=>$opd_service->id])->update($service_up);
                    }
                    
                    ##########  insert data in opd transaction table
                    if($post_data['pay_amt'] > 0)
                    {
                        $recpt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                    }
                    else
                    {
                        $recpt_no = get_today_order_id('OPD/REC/NO', 'hospital_transactions');
                    }
                    $order_receipt_no = $recpt_no;
                    $transaction_type = 'credit';
                    $transaction_id = 'TXN'.time().Auth()->User()->id;
                    $reason = 'OPD Payment';
                    $credit_amount = $post_data['pay_amt'];
                    $debit_amount = 0;
                    $remarks = $post_data['remarks'];
                    $paid_amount = $post_data['pay_amt'];
                    $payment_mode = $post_data['payment_mode']  ;
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                    HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                    if($post_data['pay_amt'] > 0)
                    {
                        update_hospital_receipt_no();
                    }
                    ##########  insert data in hospital transaction table
                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                    $department_id = $opd_conslt->department_id;
                    $order_mode = $this->order_mode;
                    $order_type = 'OPD Payment';
                    $transacton_type = 'credit';
                    $credit = $post_data['pay_amt'];
                    $debit = 0;
                    $balance = $user_hosp_wallet + $post_data['pay_amt'];
                    $payment_mode = $post_data['payment_mode'];
                    $remarks = $post_data['remarks'];
                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$opid,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                    $hospital_controller->user_hospital_balance($payment_mode, $new_transacton_type="credit", $paid_amount);
                    // $hospital_controller->user_hospital_wallet($balance);
                    $opd_wlt_up['opd_wallet_balance'] = $opd_balance;
                    $this->update_opd_wallet($opid,$opd_wlt_up);
                    
                    $other_url = 'opd-payment-receipt/'.str_replace('/','_',$order_receipt_no);
                    // return redirect()->back()->with('success','OPD Payment Successfully Done.');
                    return $response = [
                        'status' => 200,
                        'msg'=> 'OPD Payment Successfully Done.',
                        'msg_code'=>"success",
                        'other_url'=>$other_url,
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 201,
                        'msg'=> 'Balance Amount is '.round(@$page_data['opd_bill_details']['all_total_outstanding_amount']).'. Please Enter Valid Amount.',
                        'msg_code'=>"error"
                    ];
                    // return redirect()->back()->with('error','Discount amount is '.trim(@$opd_conslt->opd_wallet_balance, "-").'. Please Enter Valid Amount.');
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect('opd/opd-payments')->with([$transaction_qry['msg_code']=>$transaction_qry['msg'], 'other_url'=>$transaction_qry['other_url']]);
            }
            if($transaction_qry['status']==201)
            {
                return redirect('opd/opd-payments')->with([$transaction_qry['msg_code']=>$transaction_qry['msg']]);
            }
        }
    }
    function new_store_opd_payments(Request $request)
    {
        if($post_data = $request->all())
        {
            $request->validate([
                'uhid'  => 'required',
                'opid'  => 'required',
                'pay_amt'  => 'required|integer',
                'remarks'  => 'required',
                'payment_mode'  => 'required',
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                $uhid = $post_data['uhid'];
                $opid = $post_data['opid'];
                ##########  get balance amount by opd consultation table
                $opd_conslt = $this->hospital_controller->get_opd_consultation_row($post_data['opid']);
                $opd_wallet_balance = @$opd_conslt->opd_wallet_balance;
                $opd_balance = trim(@$opd_conslt->opd_wallet_balance, "-") - $post_data['pay_amt'];
                 ##########  get opd bill details
                $page_data['opd_bill_details'] = HospitalController::get_opd_bill_details_by_opid_uhid($opd_conslt->op_id,$opd_conslt->member_code);
                $opdWalletAmt =  trim(@$opd_conslt->opd_wallet_balance, "-");
                if(round($page_data['opd_bill_details']['all_total_outstanding_amount'])==$post_data['pay_amt'] || $opdWalletAmt==$post_data['pay_amt'])
                {
                    
                    ##########  check opd consultation fee is pending or not
                    if($opd_conslt->pending_amount==0)
                    {
                        #####   if pending amount is 0 then don't update anything.
                    }
                    else
                    {
                        #####   if opd consultation amount is pending then update amount & opd consultation wallet balance.
                        $cont_up['paid_amount'] = $opd_conslt->payable_amt;
                        $cont_up['pending_amount'] = 0;
                        OPD_Consultation::where(['op_id'=>$opd_conslt->op_id])->update($cont_up);
                    }
                    ##########  get opd service result by opid
                    $opd_services = $this->get_service_result_by_opid($opid);
                    foreach($opd_services as $opd_service)
                    {
                        if($opd_service->balance_amt==0)
                        {
                            #####   if pending amount is 0 then don't update anything.
                        }
                        else
                        {
                            $service_up['paid_amt'] = $post_data['pay_amt'] + $opd_service->paid_amt;
                            $service_up['balance_amt'] = ($post_data['pay_amt'] + $opd_service->net_discount_amount) - $opd_service->balance_amt;
                            OPD_Service::where(['id'=>$opd_service->id])->update($service_up);
                        }
                    }
                    ##########  insert data in opd transaction table
                    if($post_data['pay_amt'] > 0)
                    {
                        $recpt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                    }
                    else
                    {
                        $recpt_no = get_today_order_id('OPD/REC/NO', 'hospital_transactions');
                    }
                    $order_receipt_no = $recpt_no;
                    $transaction_type = 'credit';
                    $transaction_id = 'TXN'.time().Auth()->User()->id;
                    $reason = 'OPD Payment';
                    $credit_amount = $post_data['pay_amt'];
                    $debit_amount = 0;
                    $remarks = $post_data['remarks'];
                    $paid_amount = $post_data['pay_amt'];
                    $payment_mode = $post_data['payment_mode']  ;
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                    HospitalController::insert_opd_transactions($order_receipt_no, $uhid,$opid, $reason, $transaction_type,  $credit_amount, $debit_amount, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no);
                    if($post_data['pay_amt'] > 0)
                    {
                        update_hospital_receipt_no();
                    }
                    ##########  insert data in hospital transaction table
                    $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                    $department_id = $opd_conslt->department_id;
                    $order_mode = $this->order_mode;
                    $order_type = 'OPD Payment';
                    $transacton_type = 'credit';
                    $credit = $post_data['pay_amt'];
                    $debit = 0;
                    $balance = $user_hosp_wallet + $post_data['pay_amt'];
                    $payment_mode = $post_data['payment_mode'];
                    $remarks = $post_data['remarks'];
                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$opid,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                    $hospital_controller->user_hospital_balance($payment_mode, $new_transacton_type="credit", $paid_amount);
                    // $hospital_controller->user_hospital_wallet($balance);
                    $opd_wlt_up['opd_wallet_balance'] = $opd_balance;
                    $this->update_opd_wallet($opid,$opd_wlt_up);
                    
                    $other_url = 'opd-payment-receipt/'.str_replace('/','_',$order_receipt_no);
                    // return redirect()->back()->with('success','OPD Payment Successfully Done.');
                    return $response = [
                        'status' => 200,
                        'msg'=> 'OPD Payment Successfully Done.',
                        'msg_code'=>"success",
                        'other_url'=>$other_url,
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 201,
                        'msg'=> 'Discount amount is '.trim(@$opd_conslt->opd_wallet_balance, "-").'. Please Enter Valid Amount.',
                        'msg_code'=>"error"
                    ];
                    // return redirect()->back()->with('error','Discount amount is '.trim(@$opd_conslt->opd_wallet_balance, "-").'. Please Enter Valid Amount.');
                }
            });
            if($transaction_qry['status']==200)
            {
                $other_url = true;
                return redirect('opd/opd-payments')->with([$transaction_qry['msg_code']=>$transaction_qry['msg'], 'other_url'=>$transaction_qry['other_url']]);
            }
            if($transaction_qry['status']==201)
            {
                return redirect('opd/opd-payments')->with([$transaction_qry['msg_code']=>$transaction_qry['msg']]);
            }
        }
    }
    function opd_payment_receipt(Request $request,$receipt_no)
    {
        $page_data = get_current_page_data();
        $transaction = DB::table('opd_transactions')->where('receipt_no',$receipt_no)->first();
        $result = DB::table('opd_consultations')->where(['op_id'=>$transaction->opid])->first();
        return view('opd/opd_payment_receipt',['result'=>$result,'transaction'=>$transaction,'page_data'=>$page_data]);
    }
    function bill_cancel(Request $request)
    {
        $page_data = get_current_page_data();
        $results =OPD_Consultation::whereIn('status',[0,1])->orderBy('id','DESC')->paginate(5000);
        return view('opd/bill_cancel',['results'=>$results,'page_data'=>$page_data]);
    }
    function cancel_service(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            
            ##########  check service cart & remark is not empty
            if(@$post_data['service_cart_order_id']=='' && $post_data['remarks']=='')
            {
                return redirect()->back()->with('error',"service not selected or remark empty.");
            }
            else
            {
                $uhid = $post_data['member_code'];
                $opid = $post_data['opid'];
                if($post_data['service_type']=='service')
                {
                    ########## if required data is not empty then check service data is valid or not
                    $result = $this->hospital_controller::get_service_row_by_opid_uhid($uhid,$opid);
                    if($result==true)
                    {
                        ########## if service data is valid then update service cancel status
                        OPD_Service::where(['opid'=>$opid,'uhid'=>$uhid])->update(['cancellation_status'=>1,'cancellation_date'=>time()]);
                        for($i=0; $i<count($post_data['service_cart_order_id']); $i++)
                        {
                            ########## after update service status check service cart order id is valid or not
                            $service_cart_order_id = $post_data['service_cart_order_id'][$i];
                            $cart_service = $this->hospital_controller::get_service_cart_row_by_order_id($service_cart_order_id);
                            if($cart_service==true)
                            {
                                ##########  if service cart order id is valid then update cart service or cancel services 
                                $cancellation_order_id = 'C'.date('Y').time().$i;
                                $up['status'] = 3;
                                $up['cancellation_receipt_no'] = 'C'.date('Y').time();
                                $up['cancellation_order_id'] = $cancellation_order_id;
                                $up['cancellation_remarks'] = $post_data['remarks'];
                                $up['cancellation_date'] = time();
                                $up['cancellation_by_user_id'] = Auth()->User()->id;
                                $up['cancellation_by_user_name'] = Auth()->User()->name;
                                OPD_Service_cart::where(['order_id'=>$service_cart_order_id])->update($up);
                                #########   after cancel cart service debit amount in doctor share commission
                                ##########  check order id is valid in doctor transaction table
                                $order_mode = $this->order_mode;
                                $cart_order_id = $cancellation_order_id;
                                $order_type = 'OPD Service cancellation Comission';
                                $transacton_type = 'debit';
                                $doctor_transaction = $this->hospital_controller::get_doctor_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode);
                                if($doctor_transaction==true)
                                {
                                    ##########  if  condition is true then debit transaction in doctor transaction table
                                    $doctor_code = $doctor_transaction->member_code;
                                    $doctor_credit = 0;
                                    $doctor_debit = $doctor_transaction->credit;
                                    $doctor_remarks = 'Deduct amount in doctor Account.';
                                    $this->hospital_controller::store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks);
                                }
                                #########   after cancel cart service debit amount in referral share commission
                                ##########  check order id is valid in referral_transactions table 
                                $referral_transaction = $this->hospital_controller::get_referal_transaction_row_by_order_rec_id_order_mode($service_cart_order_id, $order_mode);
                                if($referral_transaction==true)
                                {
                                    ########## if condition is true then debit transaction in referral_transation table
                                    $referral_code = $referral_code->referral_member_code;
                                    $referral_credit = 0;
                                    $referral_debit = $doctor_transaction->credit;
                                    $referral_remarks = 'Deduct amount in referral Account.';
                                    $this->hospital_controller::store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks);
                                }
                            }
                        }
                    }
                }
                if($post_data['service_type']=='package')
                {
                    $package = DB::table('opd_packages')->where(['id'=>$post_data['service_cart_order_id'][0],'status'=>1])->first();
                    if($package)
                    {
                        $package_carts = DB::table('opd_package_carts')->where(['bill_no'=>$package->bill_no,'receipt_no'=>$package->receipt_no])->get();
                        
                        $cancellation_order_id = 'C'.date('Y').time().$i;
                        $upPac['status'] = 3;
                        $upPac['cancellation_status'] = 3;
                        $upPac['cancellation_receipt_no'] = 'C'.date('Y').time();
                        $upPac['cancellation_remarks'] = $post_data['remarks'];
                        $upPac['cancellation_date'] = time();
                        $upPac['cancellation_by_user_id'] = Auth()->User()->id;
                        $upPac['cancellation_by_user_name'] = Auth()->User()->name;
                        DB::table('opd_packages')->where(['id'=>$package->id])->update($upPac);
                        DB::table('opd_package_carts')->where(['bill_no'=>$package->bill_no,'receipt_no'=>$package->receipt_no])->update($upPac);
                    }
                }
                return redirect()->back()->with('success',"service Cancelled Successfully.");
            }
        }
        
        return view('opd/cancel_service',['page_data'=>$page_data]);
    }
    function get_opd_list_by_opid(Request $request)
    {
        $data = $request->all();
        $output = '';
        $results = OPD_Consultation::select('op_id')->where("op_id","like","%".$data['opid']."%")->whereIn('status',[0,1])->limit(10)->get();
        $output .= '<ul style="list-style: none; width: 200px;">';
        foreach($results as $result)
        {
            $output .= '<li style="border: 1px solid #e1d6d6; margin: 1px 1px 1px 1px;"><a href="javascript:void(0)" class="get_opd_services_by_opid" data-reason="cancel_opd_service" data-opid="'.$result->op_id.'">'.$result->op_id.'</a></li>';
        }
        $output .= '</ul>';

        echo $output;
    }
    function get_opd_service_by_opid(Request $request)
    {
        $data = $request->all(); 
        $output = '';
        $consultation = OPD_Consultation::where(['op_id'=>$data['opid']])->first();
        $results = OPD_Service::where(['opid'=>$data['opid']])->get();
        $packages = OpdPackage::where(['opid'=>$data['opid']])->get();
        // if(count($results)>0)
        if(true)
        {
            $output .= '
                <table class="table table-striped table-hover full-width">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No	 </th>
                        <th> OPID	 </th>
                        <th> Date	 </th>
                        <th> Receipt No	 </th>
                        <th> Type	 </th>
                        <th> Total Charge </th>
                        <th> Paid Amount </th>
                        <th> Discount Amount </th>
                        <th> Due Amount </th>
                        <th> Action</th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                $total_charge=0; $total_paid=0; $total_refund=0; $total_due=0;
                foreach($results as $result){
                    $service_bill_detail = HospitalController::get_opd_service_bill_receipt_detail($result->id, $result->timestamp);

                    $total_charge += $service_bill_detail['all_total_charge'];
                    $total_paid += $service_bill_detail['all_total_paid_amt'];
                    $total_refund += $service_bill_detail['all_total_refund'];
                    $total_discount += $service_bill_detail['all_total_discount'];
                    $total_due += $service_bill_detail['all_total_outstanding_amount'];
                    
                    if($service_bill_detail['all_total_outstanding_amount']==0)
                    {
                        $edit_btn = '<a href="javascript:void(0)" class="btn btn-info m-r-20 get_opd_service_cart_by_receipt_no" data-service_type="service" data-receipt_no="'.$result->receipt_no.'" data-opid="'.$result->opid.'">Edit</a>';
                    }
                    else
                    {
                        $return_msg = 'bill not settled yet, you can not delete or edit services.';
                        
                        $edit_btn = '<a href="javascript:void(0)" class="btn btn-info m-r-20 service_return_msg" data-return_msg="'.$return_msg.'" onclick="return confirm('.$return_msg.');">Edit</a>';
                    }
                    
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$result->opid.'</td>
                        <td>'.$result->created_at.'</td>
                        <td>'.$result->receipt_no.'</td>
                        <td>Services</td>
                        <td align="right">'.number_format($service_bill_detail['all_total_charge']).'.00</td>
                        <td align="right">'.number_format($service_bill_detail['all_total_paid_amt']).'.00</td>
                        <td align="right">'.number_format($service_bill_detail['all_total_discount']).'.00</td>
                        <td align="right">'.number_format($service_bill_detail['all_total_outstanding_amount']).'.00</td>
                        <td>'.$edit_btn.'</td>
                       
                    </tr>';
                }
                foreach($packages as $package)
                {
                    $package_bill_detail = HospitalController::get_opd_package_bill_details($package->id);
                    if($package_bill_detail['all_total_outstanding_amount']==0 && $package_bill_detail['sample_collection_status']==0)
                    {
                        $edit_btn = '<a href="javascript:void(0)" class="btn btn-info m-r-20 get_opd_service_cart_by_receipt_no" data-service_type="package" data-receipt_no="'.$package->id.'" data-opid="'.$package->opid.'">Edit</a>';
                    }
                    else
                    {
                        if($package_bill_detail['sample_collection_status']==1)
                        {
                            $return_msg = 'This Package Some Service Lab Sample Collected Successfully.';
                        }
                        else
                        {
                            $return_msg = 'bill not settled yet, you can not delete or edit services.';
                        }
                        
                        $edit_btn = '<a href="javascript:void(0)" class="btn btn-info m-r-20 service_return_msg" data-return_msg="'.$return_msg.'" onclick="return confirm('.$return_msg.');">Edit</a>';
                    }
                    $total_charge += $package_bill_detail['all_total_charge'];
                    $total_paid += $package_bill_detail['all_total_paid_amt'];
                    $total_refund += $package_bill_detail['all_total_refund'];
                    $total_discount += $package_bill_detail['all_total_discount'];
                    $total_due += $package_bill_detail['all_total_outstanding_amount'];
                    
                $output .= '
                    <tr class="odd gradeX">
                        <td>'.$i++.'</td>
                        <td>'.$package->opid.'</td>
                        <td>'.$package->created_at.'</td>
                        <td>'.$package->receipt_no.'</td>
                        <td>Package</td>
                        <td align="right">'.number_format($package_bill_detail['all_total_charge']).'.00</td>
                        <td align="right">'.number_format($package_bill_detail['all_total_paid_amt']).'.00</td>
                        <td align="right">'.number_format($package_bill_detail['all_total_discount']).'.00</td>
                        <td align="right">'.number_format($package_bill_detail['all_total_outstanding_amount']).'.00</td>
                        <td>'.$edit_btn.'</td>
                       
                    </tr>';
                }
                
                $output .= '
                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                        <td colspan="3"></td>
                        <td></td>
                        <td>Total</td>
                        <td align="right">'.number_format($total_charge).'.00</td>
                        <td align="right">'.number_format($total_paid).'.00</td>
                        <td align="right">'.number_format($total_discount).'.00</td>
                        <td align="right">'.number_format($total_due).'.00</td>
                        <td></td>
                        
                    </tr>'

                    ;
                $output .= '
                </tbody>
            </table>';
            $response_data = [
                'uhid' => @$consultation->member_code,
                'patient_name' => @$consultation->first_name.' '.@$consultation->middle_name.' '.@$consultation->last_name,
                'gender_id'=> @get_gender_by_id(@$consultation->gender)->name,
                'age'=> @$consultation->age,
                'department_id'=> @get_hospital_sub_department_by_id(@$consultation->department_id)->name,
                'company_name'=> @get_company_by_id(@$consultation->company_id)->credit_compay,
                'table_output' =>$output,
            ];
            $response = [
                'status'=>200,
                'output_data' => $output,
                'response_data'=>$response_data,
            ];
            
        }
        else
        {
            $response = [
                'status'=>201,
                'output_data' => '',
                'response_data'=>'',
            ];
        }
        return json_encode($response);
    }
    function get_opd_service_cart_by_receipt_no(Request $request)
    {
        $data = $request->all();
        $results = OPD_Service_cart::where(['receipt_no'=>$data['receipt_no'],'opid'=>$data['opid']])->get();
        if(true)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th></th>
                        <th> Sr No	 </th>
                        <th> Service/ Package Name	 </th>
                        <th> Qty	 </th>
                        <th> Unit Charge </th>
                        <th> Discount </th>
                    </tr>
                </thead>
                <tbody>';
                $i=1;
                if($data['service_type']=='service')
                {
                    foreach($results as $result){
                        $refund_amount = $result->opd_service_charge - $result->net_discount_amount;
                    $output .= '
                        <tr class="odd gradeX">
                            <td>';
                            if($result->status==1){
                    $output .= '<input type="checkbox" name="service_cart_order_id[]" class="service_cart_id" value="'.$result->order_id.'" data-service_charge="'.round($refund_amount).'" data-service_discount="'.round($result->net_discount_amount).'">
                            <input type="hidden" name="service_type" value="'.$data['service_type'].'">   
                            </td>';
                            }else{
                    $output .= '<input type="checkbox" disabled="disabled"></td>';
                            }
                    $output .= '<td>'.$i++.'</td>
                            <td>'.@get_service_master_code(@$result->service_master_id)->service_name.'</td>
                            <td>'.@$result->qunatity.'</td>
                            <td>'.@$result->opd_service_charge.'</td>
                            <td>'.@round($result->net_discount_amount).'</td>
                        </tr>';
                    }
                }
                if($data['service_type']=='package')
                {
                    $package_bill_detail = HospitalController::get_opd_package_bill_details($data['receipt_no']);
                    $output .= '
                        <tr class="odd gradeX">
                            <td>';
                            if($package_bill_detail['status']==1 && $package_bill_detail['cancellation_status']==0 && $package_bill_detail['sample_collection_status']==0){
                    $output .= '<input type="checkbox" name="service_cart_order_id[]" class="service_cart_id" value="'.$package_bill_detail['bill_id'].'" data-service_charge="'.round($package_bill_detail['all_total_charge']).'" data-service_discount="'.round($package_bill_detail['all_total_discount']).'">
                            <input type="hidden" name="service_type" value="'.$data['service_type'].'">
                            </td>';
                            }else{
                    $output .= '<input type="checkbox" disabled="disabled"></td>';
                            }
                    $output .= '<td>'.$i++.'</td>
                            <td>'.@get_mediclaim_define_packages_row_by_id(@$package_bill_detail['define_package_id'])->package_name.'</td>
                            <td>1</td>
                            <td>'.$package_bill_detail['all_total_charge'].'</td>
                            <td>'.@round($package_bill_detail['all_total_discount']).'</td>
                        </tr>';
                }
                $output .= '
                </tbody>
            </table>';
            $response = [
                'data' => $output,
                'status'=>200,
                'msg'=>'record found.',
            ];
            return json_encode($response);
        }
    }
    
    function submit_counter_collection(Request $request)
    {
        if($post_data = $request->all())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                $total_collection_amt = 0;
                for($j=0; $j<count($post_data['denomination']); $j++)
                {
                    $total_collection_amt += $post_data['amount'][$j];
                }
                $hospital_cash = Auth()->User()->hospital_cash;
                if(number_format($hospital_cash)==number_format($total_collection_amt) && $total_collection_amt >=1)
                {
                    $get_from_date = DB::table('hospital_transactions')->select('id','user_id','status','created_at')->where(['status'=>0,'user_id'=>Auth()->User()->id])->orderBy('id','asc')->first();
                    $statment_no = get_today_order_id('CO', 'hospital_counter_collections');
                    $total_amt = 0;
                    for($i=0; $i<count($post_data['denomination']); $i++)
                    {
                        if($post_data['amount'][$i]==0 && $post_data['amount'][$i]=='')
                        {
                            //echo "not insert data";
                        }
                        else
                        {
                            // insert data for fund collection & amount 
                            $total_amt += $post_data['amount'][$i];
                            $db_fund = new Hospital_counter_fund;
                            $db_fund->statment_no = $statment_no;
                            $db_fund->from_date = date('d-m-Y h:i:s', strtotime(@$get_from_date->created_at));
                            $db_fund->to_date = date('d-m-Y  h:i:s');
                            $db_fund->denominations = @$post_data['denomination'][$i];
                            $db_fund->numbers = @$post_data['number'][$i];
                            $db_fund->amounts = @$post_data['amount'][$i];
                            $db_fund->timestamp = time();
                            $db_fund->save();
                        }
                    }
                    // insert data in counter collection.
                    $db_collection = new Hospital_counter_collection;
                    $db_collection->statment_no = $statment_no;
                    $db_collection->user_id = Auth()->User()->id;
                    $db_collection->user_name = Auth()->User()->name;
                    $db_collection->from_date = date('d-m-Y h:i:s', strtotime(@$get_from_date->created_at));
                    $db_collection->bill_date = date('d-m-Y');
                    $db_collection->to_date = date('d-m-Y  h:i:s');
                    $db_collection->total_cash_deposit = $total_amt;//@$post_data['ph_total_cash_deposit'];
                    $db_collection->total_cheque_deposit = Auth()->User()->hospital_cheque;
                    $db_collection->total_online_deposit = Auth()->User()->hospital_online;
                    $db_collection->total_system_calculation = Auth()->User()->hospital_wallet_balance;
                    $db_collection->pending_amt_from_current_statment = number_format($hospital_cash) - number_format($total_collection_amt);
                    $db_collection->total_pending_handover = number_format($hospital_cash) - number_format($total_collection_amt);
                    $db_collection->total_bill_amt = Auth()->User()->hospital_total;
                    $db_collection->total_receipt_amt = $total_amt;
                    $db_collection->total_refund_amt = '';
                    $db_collection->balance = number_format($hospital_cash) - number_format($total_collection_amt);
                    $db_collection->remarks = @$post_data['remarks'];
                    $db_collection->timestamp = time();
                    $db_collection->save();
                    $last_ins_id = DB::getPDO()->lastInsertId();
                    
                    ##########  insert data in hospital transaction
                    $user_hosp_wallet = intval(Auth()->User()->hospital_wallet_balance);
                    $uhid = '';
                    $order_receipt_no = $statment_no;
                    $department_id = '';
                    $order_mode = 'Counter';
                    $order_type = 'Counter Submit';
                    $transacton_type = 'debit';
                    $credit = 0;
                    $debit = $user_hosp_wallet;
                    $balance = round($user_hosp_wallet - Auth()->User()->hospital_wallet_balance,2);
                    $payment_mode = 'Cash';
                    $bank_id = '';
                    $cheque_date = '';
                    $check_number = '';
                    $online_payment_type_id = '';
                    $online_card_number = '';
                    $online_bank_id = '';
                    $online_reference_no = '';
                    $remarks = 'Counter Submited Successfully.';

                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$op_id,$order_mode,$order_type,$transacton_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks);
                    
                    ##########  update hospital transaction with user id & statment number
                    $up_db['counter_statement_no'] = $statment_no;
                    $up_db['counter_collection_id'] = $last_ins_id;
                    $up_db['status'] = 1;
                    Hospital_transaction::where(['user_id'=>Auth()->User()->id,'user_name'=>Auth()->User()->name,'status'=>0])->update($up_db);
                    ##########  update user hospital wallet
                    $hospital_cash = intval(Auth()->User()->hospital_cash);
                    $hospital_cheque = intval(Auth()->User()->hospital_cheque);
                    $hospital_online = intval(Auth()->User()->hospital_online);
                    $hospital_total = intval(Auth()->User()->hospital_total);
                    $up_user['hospital_wallet_balance'] = $balance;
                    $up_user['hospital_cash'] = round($hospital_cash - Auth()->User()->hospital_cash,2);
                    $up_user['hospital_cheque'] = round($hospital_cheque - Auth()->User()->hospital_cheque,2);
                    $up_user['hospital_online'] = round($hospital_online - Auth()->User()->hospital_online,2);
                    $up_user['hospital_total'] = round($hospital_total - Auth()->User()->hospital_total,2);
                    User::where(['id'=>Auth()->User()->id,'name'=>Auth()->User()->name])->update($up_user);
                    return $response = [
                        'code' => 200,
                        'msg'=> 'Counter Collection submited successfully.',
                        'status' => 'success',
                    ];
                }
                else
                {
                    return $response = [
                        'code' => 201,
                        'msg'=> 'Collection Amount is Invalid, Your Collection amount is: '.number_format($hospital_cash),
                        'status' => 'error',
                    ];
                }
            });
            if($transaction_qry['code']==200)
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['status'],$transaction_qry['msg']);
            }
        }
        else
        {
            $hospital_collection = Hospital_collection::sum('amount');
            $page_data = array("page_title" => "Submit Counter Collection", "page_url" => "opd/transaction/submit-counter-collection",'store_url'=>'opd/transaction/submit-counter-collection');
            return view('opd/submit_counter_collection',['page_data'=>$page_data,'hospital_collection'=>$hospital_collection]);
        }
        
    }
    ####################################################################################
    ####################    function for all receipt goes here       ###################
    ####################################################################################
    function opd_discharge_bill_receipt(Request $request,$id,$timestamp)
    {
        $result = OPD_Consultation::where(['id'=>$id,'timestamp'=>$timestamp])->first();
        $opd_services = OPD_Service::where(['uhid'=>$result->member_code,'opid'=>$result->op_id])->get();
        $opd_service_carts = OPD_Service_cart::where(['uhid'=>$result->member_code,'opid'=>$result->op_id])->get();
        return view('opd/opd_discharge_bill_receipt',['result'=>$result,'opd_service_carts'=>$opd_service_carts,'opd_services'=>$opd_services]);
    }
    ####################################################################################
    ####################    function javascript, jquery ajax       #####################
    ####################################################################################
    function get_service_heads_by_billing_head_id(Request $request)
    {
        if($post_data = $request->post())
        {
            $output = '';
            $results = DB::table('service_heads')->select('id','billing_head_id','name')->where(['billing_head_id'=>$post_data['request_id']])->get();
            if($results)
            {
                $output .= '<option value="">~~ All ~~</option>';
                foreach($results as $result)
                {
                    $output .= '<option value="'.$result->id.'">'.$result->name.'</option>';
                }
                echo $output;
            } 
        }
    }
    function get_service_masters_by_service_head_id(Request $request)
    {
        if($post_data = $request->post())
        {
            $output = '';
            $results = DB::table('service_masters')->select('id','service_head_id','sm_code','service_name')->where(['service_head_id'=>$post_data['request_id']])->get();
            if($results)
            {
                $output .= '<option value="">~~ All ~~</option>';
                foreach($results as $result)
                {
                    $output .= '<option value="'.$result->sm_code.'">'.$result->service_name.'</option>';
                }
                echo $output;
            } 
        }
    }
}

