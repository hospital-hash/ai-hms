<?php

namespace App\Http\Controllers\IPD;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\IPD\MasterIPDController;
use Illuminate\Http\Request; 
use Session;
use App\Models\Bed_master;
use App\Models\IPD\{
    IPD_bed_transfer,
    IPD_company_ward_change,
    Ipd_Doctor_Transfer,
    IPD_service_cart,
    IPD_service,
    IPD_service_session_cart,
    IPD_transaction,
    IPD_Payment,
    IPD_Consultation,
    Ipd_package_session_cart,
    Ipd_package,
    Ipd_package_cart,
    IpdTpaPacakageSessionCart,
    IpdTpaPacakageCart,
    IpdTpaPackage,
    IpdFinalDiagnostic,
    IpdIcdEntrySessionCart,
    IpdIcdEntry,
    IpdDischargePatientModify,
    IpdManualService,
    IpdManualServiceCart
};

use App\Models\Pharmacy\{
    Ph_intra_store_issue_to_patient_session_cart,
    Ph_intra_store_issue_to_patient_cart,
    Ph_intra_store_issue_to_patient,
    Ph_intra_store_return_from_patient
    
};
use App\Models\Mediclaim\{
    Mediclaim_define_group,
    Mediclaim_define_package,
    Mediclaim_package_detail,
    Mediclaim_package_head,
    Mediclaim_pharmacy_package_master,
    Mediclaim_service_package_master,
    MediclaimSurgicalPackage
};
    
use App\Models\Admin\{
    Admin_refund_approval,
    Hospital_pharmacy_discount_approval,
    Admin_discount_approval,
    User_role,
    User_role_permission,
};
use App\Models\OT\{
    Ot_request_ot_booking
};
use App\Http\Controllers\HospitalController;
use App\Models\Hospital_discount_approval;
use Dompdf\Dompdf;
use PDF;
use QRCode;
use Illuminate\Support\Facades\Crypt;
use App\Models\Patient;
use Illuminate\Support\Str;
use App\Models\Hospital\Hospital_token;
use App\Models\MRD\NursingCareIpdPharmacy;
use Carbon\Carbon;

error_reporting(0);
class IPDController extends MasterIPDController
{
    public $order_mode = 'IPD';
    private $uuid;
    protected $qr_code_name;
    function __construct()
    {
        $this->uuid = Str::uuid()->toString();   
        $this->qr_code_name = time().mt_rand(00,99);
        $this->hospital_controller = new HospitalController;
    }
    function ipd_consultaion(Request $request,$id='',$uhid='')
    {
        $page_data = array("page_title" => "IPD Consultations", "page_url" => "ipd/ipd-consultation",'store_url'=>'ipd/store-ipd-consultation');
        $results =IPD_Consultation::where('status',1)->orderBy('id','DESC')->paginate(10);
        if($uhid)
        {
            $dycryptUhid = Crypt::decryptString($uhid);
            $page_data['patient'] = Patient::where(['patient_code'=>$dycryptUhid,'id'=>$id])->first();
            if($page_data['patient']==true)
            {
                // dd($page_data['patient']->patient_code);
                return view('ipd/ipd_consultation',['results'=>$results,'page_data'=>$page_data]);
            }
            else
            {
                return redirect()->back()->with('error','Invalid UHID');
            }
        }
        return view('ipd/ipd_consultation',['results'=>$results,'page_data'=>$page_data]);
        // $page_data = array("page_title" => "IPD Services", "page_url" => "opd/opd-services",'store_url'=>'store-ipd-services');
        // // select('member_code','ip_id','title','first_name','middle_name','last_name','patient_full_name','company_id','company_name','department_id','department_name','sub_ward_id','bed_id','bed_name')->
        // $results =IPD_Consultation::where('status',1)->orderBy('id','DESC')->get();
        // return view('ipd/ipd_services',['results'=>$results,'page_data'=>$page_data]);
    }
    function search_admission(Request $request)
    {
        $page_data = get_current_page_data();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
          
            $query = IPD_Consultation::query();
            if($post_data['uhid'] != '')
            {
                $query->where(['member_code'=>$post_data['uhid']]);
            }
            if($post_data['ipid'] != '')
            {
                $query->where(['ip_id'=>$post_data['ipid'],'status'=>1]);
            }
            if($post_data['uhid'] == '' && $post_data['ipid'] == '')
            {
                $query->where(['status'=>1]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/search_admission',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('ipd/search_admission',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function get_beds_by_sub_ward_id(Request $request)
    {
        $output = '';
        $data = $request->all();
        $results = Bed_master::where(['sub_ward_id'=>$data['sub_ward_id'],'status'=>1])->get();
        if($results)
        {
            $output .= '<option value="">~~ Select Bed ~~</option>';
            foreach($results as $result)
            {
                $output .= '<option value="'.$result->id.'">'.$result->bed_number.'</option>';
            }
            echo $output;
        } 
    }
    function store_ipd_consultation(Request $request)
    {
        if($post_data = $request->all())
        {
            $patient = DB::table('patients')->where('patient_code',$post_data['member_code'])->first();
            $IpdConsulation = IPD_Consultation::where(['member_code'=>$post_data['member_code'],'status'=>1])->first();
            $years = substr($patient->years,0,3); $months = substr($patient->months,0,3); $days = substr($patient->days,0,3);
            $patientDob = getDateOfBirthByYYMMDD($years,$months,$days);
            
            $ageCalculator = calculateAge($patientDob); 
            $patientCurrentAge = $ageCalculator['years']. ' '. $ageCalculator['months']. ' '. $ageCalculator['days'];
            if($patient==true)
            {
                if($patient->patient_type!=Auth()->User()->user_type)
                {
                    return redirect()->back()->with('error','This Patient is '.$patient->patient_type.', You are not allowed Book Consultation.');
                }
                if($IpdConsulation==true)
                {
                    return redirect()->back()->with('error','This Patient already admitted in hospital.');
                }
                else
                {
                    $validated = $request->validate([
                        'appt_number' => 'required',
                        'member_code' => 'required',
                        'ipid' => 'required',
                        'attendant_name' => 'required',
                        'attendant_mobile' => 'required',
                        'company_id' => 'required',
                        // 'abha_id' => 'required',
                        'department_id' => 'required',
                        'doctor_code' => 'required',
                        'sub_ward_id' => 'required',
                        'bed_id' => 'required',
                        'first_document' => 'mimes:png,jpg,jpeg,pdf|max:2048',
                        'second_document' => 'mimes:png,jpg,jpeg,pdf|max:2048'
                    ]);
                    // genrate qr code for ipd consultation
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/ipd_consultation/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                    
                    $first_document = $request->file('first_document');
                    if($request->hasFile('first_document'))
                    {
                        $documentPath = website_setting()->assets.'/ipd/ipdConsultation';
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
                        $documentPath = website_setting()->assets.'/ipd/ipdConsultation';
                        $second_document_name = @time().$second_document->getClientOriginalName();
                        @$second_document->move($documentPath,$second_document_name);
                    }
                    else
                    {
                        $second_document_name = '';
                    }
                    
                    $db = new IPD_Consultation;
                    $appointment_number = global_hospital_bill_no();//get_patient_current_ipid('IPD/CONST', 'ipd_consultations');
                    $ipid = get_patient_current_ipid('IPID', 'ipd_consultations');
                    $db->appointment_number = $appointment_number;
                    $db->member_code = $post_data['member_code'];
                    $db->ip_id = $ipid;
                    $db->qr_code = $qrcode;
                    $db->title = $patient->title;
                    $db->first_name = $post_data['first_name'];
                    $db->middle_name = $post_data['middle_name'];
                    $db->last_name = $post_data['last_name'];
                    $db->patient_full_name = @get_patient_by_patient_code(@$post_data['member_code'])->title.' '.@get_patient_by_patient_code(@$post_data['member_code'])->first_name.' '.@get_patient_by_patient_code(@$post_data['member_code'])->middle_name.' '.@get_patient_by_patient_code(@$post_data['member_code'])->last_name;
                    $db->email = $post_data['email'];
                    $db->mobile = $post_data['mobile'];
                    $db->gender = $patient->gender_id;
                    $db->age = $patientCurrentAge;//$post_data['age'];
                    $db->local_address = $post_data['local_address'];
                    $db->area = $post_data['area'];
                    $db->attendant_name = $post_data['attendant_name'];
                    $db->attendant_with_patient = $post_data['attendant_with_patient'];
                    $db->attendant_address = $post_data['attendant_address'];
                    $db->attendant_mobile = $post_data['attendant_mobile'];
                    $db->attendant_email = $post_data['attendant_email'];
                    $db->company_id = $post_data['company_id'];
                    $db->company_name = get_company_by_id($post_data['company_id'])->credit_compay;
                    $db->ref_letter_no = $post_data['ref_letter_no'];
                    $db->id_card_no = $post_data['id_card_no'];
                    $db->abha_id = $post_data['abha_id'];
                    $db->department_id = $post_data['department_id'];
                    $db->department_name = get_hospital_sub_department_by_id($post_data['department_id'])->name;
                    $db->doctor_id = $post_data['doctor_code'];
                    $db->doctor_unit_id = $post_data['doctor_unit_id'];
                    $db->sub_ward_id = $post_data['sub_ward_id'];
                    $db->bed_id = $post_data['bed_id'];
                    $db->bed_name = get_bed_by_id($post_data['bed_id'])->bed_number;
                    $db->chargeable_tariff = $post_data['chargeable_tariff'];
                    $db->treating_doctor_id = $post_data['treating_doctor'];
                    $db->mlc = $post_data['mlc'];
                    $db->remark = $post_data['remarks'];
                    $db->referred_type_id = $post_data['referral_type_id'];
                    $db->referred_by_id = $post_data['referred_by_master_id'];
                    $db->chief_complain_id = $post_data['chief_complain_id'];
                    $db->package_id = $post_data['package_id'];
                    $db->patient_type = $post_data['patient_type'];
                    $db->package_status = $post_data['package_status'];
                    $db->provisional_diagnosis = $post_data['provisional_diagnosis'];
                    $db->first_document_name = $post_data['first_document_name'];
                    $db->first_document = $first_document_name;
                    $db->second_document_name = $post_data['second_document_name'];
                    $db->second_document = $second_document_name;
                    $db->consultation_type = $patient->patient_type;
                    $db->center_code = Auth()->User()->center_code;
                    $db->user_id = Auth()->User()->id;
                    $db->user_name = Auth()->User()->name;
                    $db->timestamp = time();
                    $db->save();
                    update_hospital_bill_no();
                    if($patient->patient_type=='internal')
                    {
                        ##########  send sms 
                        $mobile = get_member_by_code(str_replace(' ','',$post_data['doctor_code']))->mobile;
                        $msg = "Dear sir Patient ".$db->patient_full_name."has been admitted under your care in (bed no. ".get_bed_by_id($post_data['bed_id'])->bed_number."Ward ".get_sub_ward_by_id($post_data['sub_ward_id'])->name.") united medicity";
                        //send_mobile_sms($mobile,$msg);
                    }
                    
                    
                    ##########  insert data in hospital service transaction
                    $data['patient_mode'] = $this->order_mode;
                    $data['transaction_for'] = 'IPD Admission';
                    $data['transaction_for_type'] ='';
                    $data['transaction_for_id'] = $db->id;
                    $data['transaction_for_no'] = $appointment_number;
                    $data['uhid_wpid'] = $post_data['member_code'];
                    $data['ipid_opid'] = $ipid;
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
                    $data['ward_id'] = $post_data['sub_ward_id'];
                    $data['ward_name'] = get_sub_ward_by_id($post_data['sub_ward_id'])->name;
                    $data['bed_id'] = $post_data['bed_id'];
                    $data['bed_name'] = get_bed_by_id($post_data['bed_id'])->bed_number;
                    $data['admission_type'] = $post_data['patient_type'];
                    $data['chief_complain_id_or_provisnal_diagnostic_id'] = $post_data['provisional_diagnosis'];
                    $data['chief_complain_id_or_provisnal_diagnostic_name'] = get_ipd_provisional_diagnoses_row_by_id($post_data['provisional_diagnosis'])->name;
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
                    
                    ########## after ipd admission update bed master
                    $bed_id = $post_data['bed_id'];
                    $update_data['status'] = 0;
                    $this->update_bed_master($bed_id, $update_data);
                    $other_url = 'ipd_consultation_receipt/'.$db->id;
                    return redirect()->back()->with(['success'=>'IPD Consultation Booked successfully.','other_url'=>$other_url]);
                }
            }
            else
            {
                return redirect()->back()->with('error','Invalid Patient.');
            }
        }
    }
    function edit_ipd_consultation(Request $request,$aptNo='',$timestamp='')
    {
        $page_data = array("page_title" => "IPD Consultations", "page_url" => "ipd/ipd-consultation",'store_url'=>'ipd/store-ipd-consultation');
        $row = IPD_Consultation::where(['appointment_number'=>$aptNo,'timestamp'=>$timestamp])->orderBy('id','DESC')->first();    
        $page_data['patient'] = Patient::where(['patient_code'=>$row->member_code])->first();
        if($post_data = $request->post())
        {
            $validated = $request->validate([
                'attendant_name' => 'required',
                'attendant_mobile' => 'required',
                'company_id' => 'required',
                'department_id' => 'required',
                'doctor_code' => 'required',
                'sub_ward_id' => 'required',
                'bed_id' => 'required',
                'first_document' => 'mimes:png,jpg,jpeg,pdf|max:2048',
                'second_document' => 'mimes:png,jpg,jpeg,pdf|max:2048'
            ]);
            // $first_document = $request->file('first_document');
            // if($request->hasFile('first_document'))
            // {
            //     $documentPath = website_setting()->assets.'/ipd/ipdConsultation';
            //     $first_document_name = @time().$first_document->getClientOriginalName();
            //     @$first_document->move($documentPath,$first_document_name);
            // }
            // else
            // {
            //     $first_document_name = '';
            // }
            // $second_document = $request->file('second_document');
            // if($request->hasFile('second_document'))
            // {
            //     $documentPath = website_setting()->assets.'/ipd/ipdConsultation';
            //     $second_document_name = @time().$second_document->getClientOriginalName();
            //     @$second_document->move($documentPath,$second_document_name);
            // }
            // else
            // {
            //     $second_document_name = '';
            // }
            
            $db['attendant_name'] = $post_data['attendant_name'];
            $db['attendant_with_patient'] = $post_data['attendant_with_patient'];
            $db['attendant_address'] = $post_data['attendant_address'];
            $db['attendant_mobile'] = $post_data['attendant_mobile'];
            $db['attendant_email'] = $post_data['attendant_email'];
            $db['company_id'] = $post_data['company_id'];
            $db['company_name'] = get_company_by_id($post_data['company_id'])->credit_compay;
            $db['ref_letter_no'] = $post_data['ref_letter_no'];
            $db['id_card_no'] = $post_data['id_card_no'];
             $db['abha_id'] = $post_data['abha_id'];
            $db['department_id'] = $post_data['department_id'];
            $db['department_name'] = get_hospital_sub_department_by_id($post_data['department_id'])->name;
            $db['doctor_id'] = $post_data['doctor_code'];
            $db['doctor_unit_id'] = $post_data['doctor_unit_id'];
            $db['sub_ward_id'] = $post_data['sub_ward_id'];
            $db['bed_id'] = $post_data['bed_id'];
            $db['bed_name'] = get_bed_by_id($post_data['bed_id'])->bed_number;
            $db['chargeable_tariff'] = $post_data['chargeable_tariff'];
            $db['treating_doctor_id'] = $post_data['treating_doctor'];
            $db['mlc'] = $post_data['mlc'];
            $db['remark'] = $post_data['remarks'];
            $db['referred_type_id'] = $post_data['referral_type_id'];
            $db['referred_by_id'] = $post_data['referred_by_master_id'];
            $db['chief_complain_id'] = $post_data['chief_complain_id'];
            $db['package_id'] = $post_data['package_id'];
            $db['patient_type'] = $post_data['patient_type'];
            $db['package_status'] = $post_data['package_status'];
            $db['provisional_diagnosis'] = $post_data['provisional_diagnosis'];
            $db['first_document_name'] = $post_data['first_document_name'];
            // $db['first_document'] = $first_document_name;
            $db['second_document_name'] = $post_data['second_document_name'];
            // $db['second_document'] = $second_document_name;
            
            IPD_Consultation::where(['appointment_number'=>$aptNo,'timestamp'=>$timestamp])->update($db);
            return redirect('admin/transaction/manage-ipd/manage-ipd-admission')->with('success','Data Update Successfully');
        }
        return view('ipd/ipd_consultation',['row'=>$row,'page_data'=>$page_data]);
    }
    function store_provisional_diagnosis(Request $request)
    {
        $postData = $request->post();
        $insDb['code'] = time();
        $insDb['status'] = 1;
        $insDb['name'] = $postData['name'];
        $insDb['created_by_id'] = Auth()->User()->id;
        $insDb['created_by_name'] = Auth()->User()->name;
        $insDb['timestamp'] = time();
        $insDb['created_at'] = date('Y-m-d H:i:s');
        $insDb['updated_at'] = date('Y-m-d H:i:s');
        DB::table('ipd_provisional_diagnoses')->insert($insDb);
        return redirect()->back()->with('success','New Diagnostic Added Successfully.');
        
    }
    function ipd_consultation_receipt(Request $request, $id='')
    {
        $page_data = get_current_page_data();
        if($data = $request->all())
        {
            $result =IPD_Consultation::where(['ip_id'=>$data['ipid'],'id'=>$data['id']])->first();
            if($result)
            {
                $dompdf = new Dompdf();
                ##########  code for view pdf
                // $dompdf->loadHtml(view('ipd_consultation_receipt',['result'=>$result]));
                // $dompdf->setPaper('A4', 'portrait');   // set pdf size
                // $dompdf->render();      //  render html as pdf
                // $dompdf->stream('demo.pdf',['Attachment'=>false]);      //  output genrate pdf to browser
                // return view('ipd_consultation_receipt');
                ##########  code for download pdf
                $pdf_view = PDF::loadview('ipd/ipd_consultation_receipt',['result'=>$result]);
                $name_pdf = $data['ipid'];
                return $pdf_view->download($name_pdf.".pdf");
            }
            else
            {
                return redirect()->back()->with('error','Invalid IPID please try again latter.');
            }
        }
        else
        {
            $result = IPD_Consultation::where(['id'=>$id])->first();
            return view('ipd/ipd_consultation_receipt',['result'=>$result, 'page_data'=>$page_data]);
        }
    }
    function ipd_payments(Request $request)
    {
        $page_data = array("page_title" => "IPD Payments", "page_url" => "opd/opd-services",'store_url'=>'store-opd-services');
        $results = MasterIPDController::get_admitted_patient_by_user_type();
        return view('ipd/ipd_payments',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_result_for_ipd_table_search(Request $request)
    {
        $data = $request->all();
        // $search_query = IPD_Consultation::query();
        $search_query = IPD_Consultation::select([
            'member_code',
            'ip_id',
            'company_id',
            'department_id',
            'bed_id',
            'created_at'
        ])->where('status', 1);
        if($data['search_ipd_uhid']!='')
        {
            $search_query->where("member_code","like","%".$data['search_ipd_uhid']."%");
        }
        if($data['search_ipd_ipid']!='')
        {
            $search_query->where("ip_id","like","%".$data['search_ipd_ipid']."%");
        }
        if($data['search_ipd_patient']!='')
        {
            $search_query->where("first_name","like","%".$data['search_ipd_patient']."%");
        }
        if($data['search_ipd_created_at']!='')
        {
            $search_query->where("created_at","like","%".$data['search_ipd_created_at']."%");
        }

        $results = $search_query->get();
        $output = '';
        $i=1;
        foreach($results as $result)
        {
            $output .= '
            <tr class="odd gradeX">
                <td nowrap>'.$i++.'</td>
                <td nowrap>
                    <a href="javascript:void(0)" class="get_ipd_patient_data add_btn" data-uhid="'.@$result->member_code.'" data-ipid="'.$result->ip_id.'">'.$result->member_code.'</a>
                </td>
                <td nowrap>'.$result->ip_id.'</td>
                <td nowrap>'.
                    @get_patient_by_patient_code($result->member_code)->title.' '.
                    @get_patient_by_patient_code($result->member_code)->first_name.' '.
                    @get_patient_by_patient_code($result->member_code)->middle_name.' '.
                    @get_patient_by_patient_code($result->member_code)->last_name
                .'</td>
                <td nowrap>'.get_company_by_id($result->company_id)->credit_compay.'</td>
                <td nowrap>'.get_hospital_sub_department_by_id($result->department_id)->name.'</td>
                <td nowrap>'.get_bed_by_id($result->bed_id)->bed_number.'</td>
                <td nowrap>'.@$result->created_at.'</td>
            </tr>
            ';
        }
        echo count($results);
        echo $output;
    }
    function get_ipd_patient_data_by_uhid_ipid(Request $request)
    {
        $post_data = $request->all();
        $response = array();
        $member_code = $request->get('member_code');
        $ipid = $request->get('ipid');
        $result = IPD_Consultation::where(['member_code'=>$member_code,'ip_id'=>$ipid,'status'=>1])->first();
        $gender = DB::table('genders')->where('id',@$result->gender_id)->first();
        $company = DB::table('tpa_masters')->select('id','credit_compay','type','mediclaim_status')->where('id',@$result->company_id)->first();
        $dept = DB::table('hospital_sub_departments')->select('id','name')->where('id',@$result->department_id)->first();
        $doctor = DB::table('members')->select('member_code','first_name','middle_name','last_name')->where('member_code',@$result->doctor_id)->first();
        $patient_name = @get_patient_selected_row_by_patient_code($result->member_code)->first_name.' '.@get_patient_selected_row_by_patient_code($result->member_code)->middle_name.' '.@get_patient_selected_row_by_patient_code($result->member_code)->last_name;
        $patient_gender = get_patient_selected_row_by_patient_code($result->member_code)->gender_id; 
        $sub_ward = DB::table('sub_wards')->select('id','name','ward_master_id')->where('id',@$result->sub_ward_id)->first();
        $bed = DB::table('bed_masters')->where(['id'=>$result->bed_id])->first();
        $ipdDiscountFlag = 0;
        if($company->mediclaim_status=='false')
        {
            $ipdDiscountFlag = 1;
        }
        $data = [
            'uhid'=>@$result->member_code,
            'ipid' =>@$result->ip_id,
            // 'patient_name' =>@$result->first_name.' '.@$result->middle_name.' '.@$result->last_name,
            'patient_name' =>$patient_name,
            'doctor_name' =>@get_member_by_code($result->doctor_id)->first_name.' '.@get_member_by_code($result->doctor_id)->middle_name.' '.@get_member_by_code($result->doctor_id)->last_name,
            'age' => @get_patient_selected_row_by_patient_code($result->member_code)->age,
            'gender' => @get_gender_by_id($patient_gender)->name,
            'department' => @$dept->name,
            'company' =>@$company->credit_compay,
            'doctor' => @$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name,
            'ward' =>@$sub_ward->name,
            'bed_no' =>@$bed->bed_number,
            'ward_master_id' => @$sub_ward->ward_master_id,
            'ipd_company_id' => @$result->company_id,
            'ipd_company_name' => @get_company_by_id($result->company_id)->credit_compay,
            'referred_by_master_id' => @$result->referred_by_id,
            'created_at' => substr($result->created_at,0,20),
            'balance_amt' => $result->ipd_wallet_balance,
            'ipdDiscountFlag'=>$ipdDiscountFlag,

        ];
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$data,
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
    function get_ipd_transaction_details(Request $request)
    {
        $response = array();
        $total_debit = 0;
        $discount_amt = 0;
        $total_credit = 0;
        $member_code = $request->get('member_code');
        $ipid = $request->get('ipid');
        $consultation = IPD_Consultation::where(['member_code'=>$member_code,'ip_id'=>$ipid,'status'=>1])->first();
        $results = IPD_transaction::where(['uhid'=>$member_code,'ipid'=>$ipid,'status'=>1])->get();
        if($results)
        {
            $output = '';
            $output .= '
                Payment Details
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Receipt No	 </th>
                        <th> Received Amt </th>
                        <th> Refund Amt </th>
                        <th> Write off </th>
                        <th> Transaction Date </th>
                        <th>Bank Name	</th>
                        <th>Reference No</th>
                        <th>Payment Mode	</th>
                        <th>Action	</th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=1;
            $total_refund_amount = 0; $total_paid_amt= 0;
            foreach($results as $result)
            {
                $total_credit +=$result->credit_amount;
                $total_debit +=$result->debit_amount;
                $total_balance = $result->balance_amt;
                $discount_amt +=$result->discount_amt;
                $refund_amt = ($result->reason=='Refund Balance') ?  $result->debit_amount : 0;
                $total_refund_amount += $refund_amt;
                if($result->reason=='Add Balance' || $result->reason=='Refund Balance')
                {
                    $total_paid_amt +=$result->credit_amount;
                    $output .= '
                        <tr class="odd gradeX">
                            <td>'.$i++.'</td>
                            <td>'.$result->receipt_no.'</td>
                            <td>'.$result->credit_amount.'</td>
                            <td>'.$refund_amt.'</td>
                            <td>00</td>
                            <td>'.$result->created_at.'</td>
                            <td></td>
                            <td>'.$result->reference_no.'</td>
                            <td>'.$result->payment_mode.'</td>
                            <td><a href="/ipd/transaction/ipd-payment-receipt/'.$result->receipt_no.'/'.$result->id.'" target="blank" class="btn btn-info m-r-20">Print</a></td>
                        </tr>
                    ';
                }
            }
            $output .= '</tbody>
            </table>';
            $response = [
                'status'=>200,
                'table_data' =>$output,
                'credit_amt' =>number_format($total_credit),
                'debit_amt'=>number_format($total_refund_amount),//number_format($total_debit, 2),
                'discount_amt'=>number_format($discount_amt),
                'remaining_amt'=>number_format(@$result->balance_amt + $consultation->ipd_pharmacy_wallet_balance),
                'total_refund_amt' => number_format($total_refund_amount),
                'wallet_balance' => number_format($consultation->ipd_wallet_balance),
                'ipd_paid_amount' =>number_format($total_paid_amt),
            ];
        } 
        return json_encode($response);

    }
    function ipd_pharmacy_intra_store_issue_to_patient_items(Request $request)
    {
        $response = array();
        
        $member_code = $request->get('member_code');
        $ipid = $request->get('ipid');
        $consultation = IPD_Consultation::where(['member_code'=>$member_code,'ip_id'=>$ipid,'status'=>1])->first();
        $results = DB::table('ph_intra_store_issue_to_patient_carts')->where(['uh_id'=>$member_code,'ip_id'=>$ipid,'status'=>1])->get();
        if($results)
        {
            $printfunction = "print_function('sale_print_receipt')";
            $output = '';
            $output .= '
                Pharmacy Details <a href="javascript:void(0)" class="btn btn-info m-r-20" onClick="'.$printfunction.'" style="float:right;">Print</a>
                <div id="sale_print_receipt">
                <table class="table table-striped table-hover full-width">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No</th>
                        <th> Item Name	 </th>
                        <th> Batch No </th>
                        <th> Exp </th>
                        <th> Unit </th>
                        <th> Qty </th>
                        <th> Price </th>
                        <th> Discount </th>
                        <th> Net Amt </th>
                        <th> Created At </th>
                        <th> User </th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=1;
            $total_amount = 0; $total_qty = 0;
            $discount_amt = 0; $totalSalePrice = 0;
            foreach($results as $result)
            {
                $batch = get_ph_batch_by_batch_no_batch_id($result->batch_no);
                $totalSalePrice += $result->sale_item_amount;
                $batchMrp = ($batch->mrp) ? $batch->mrp : .1;
                $total_amt += $result->sale_item_amount - $result->discount_amount;
                $total_qty += $result->loose_quantity;
                $newPackqty = $result->sale_item_amount/$batchMrp;
                $newLooseQty = round($newPackqty * $result->item_unit);
                $looseQty = ($result->loose_quantity==null) ? $newLooseQty : $result->loose_quantity;
                if($result->discount_type=='percent')
                {
                    $ipdPhdiscountAmt = ($result->sale_item_amount * $result->discount_type_amt)/100;
                    $discount_amt += $ipdPhdiscountAmt;
                }
                // $discount_amt += $result->discount_amount;
                $output .= '
                    <tr class="odd gradeX">
                        <td nowrap>'.$i++.'</td>
                        <td nowrap>'.$result->item_name.'</td>
                        <td nowrap>'.$result->batch_no.'</td>
                        <td nowrap>'.$result->exp_date.'</td>
                        <td nowrap>'.$result->item_unit.'</td>
                        <td nowrap><strong style="float:right;">'.number_format($looseQty,2).'</strong></td>
                        <td nowrap><strong style="float:right;">'.number_format($result->sale_item_amount,2).'</strong></td>
                        <td nowrap><strong style="float:right;">'.number_format($result->discount_amount,2).'</strong></td>
                        <td nowrap><strong style="float:right;">'.number_format(($result->sale_item_amount - $result->discount_amount),2).'</strong></td>
                        <td nowrap>'.$result->created_at.'</td>
                        <td nowrap>'.$result->created_by_name.'</td>
                    </tr>
                ';
            }
            $output .= '
                <tr class="odd gradeX">
                    <td></td>
                    <td colspan="4">Total</td>
                    <td><strong style="float:right;">'.$total_qty.'.00</strong></td>
                    <td><strong style="float:right;">'.round($totalSalePrice).'.00</strong></td>
                    <td><strong style="float:right;">'.round($discount_amt).'.00</strong></td>
                    <td><strong style="float:right;">'.round($total_amt).'.00</strong></td>
                </tr>
            ';
            $output .= '</tbody>
            </table></div>';
            $response = [
                'status'=>200,
                'table_data' =>$output,
                'pharamcy_total_discount_amt' =>round($discount_amt).'.00',
                'pharamcy_total_amt'=>round($total_amt).'.00',
            ];
        } 
        return json_encode($response);

    }
    function ipd_services_recript(Request $request,$ipid, $req_no)
    {
        $page_data = get_current_page_data();
        $ipid = str_replace('_','/',$ipid);
        $req_no = str_replace('_','/',$req_no);
        $page_data['ipd_service'] = IPD_service::where(['request_id'=>$req_no,'ipid'=>$ipid])->groupBy('request_id')->first();
        $page_data['ipd_services_cart'] = IPD_service_cart::where(['request_id'=>$req_no,'ipid'=>$ipid])->where('status','!=',6)->get();
        $result = IPD_Consultation::where(['ip_id'=>$page_data['ipd_service']->ipid,'member_code'=>$page_data['ipd_service']->uhid])->first();
        return view('ipd/ipd_services_receipt',['page_data'=>$page_data,'result'=>$result]);
    }
    function ipd_service_details(Request $request)
    {
        $response = array();
        $total_debit = 0;
        $discount_amt = 0;
        $total_credit = 0;
        $member_code = $request->get('member_code');
        $ipid = $request->get('ipid');
        $results = IPD_service::select('service_status','cancellation_status','receipt_no','request_id','user_name','created_at','id','ipid','cancellation_receipt_no')->where(['uhid'=>$member_code,'ipid'=>$ipid])->get();
        if($results)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Request No </th>
                        <th> Service Name </th>
                        <th> User </th>
                        <th> Date & Time</th>
                        <th>Print</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=1;
            if(count($results)>0)
            foreach($results as $result)
            {
                $cart_flag = 0;
                $service_carts = DB::table('ipd_service_carts')->select('status','receipt_no','service_master_id','cancellation_date')->where(['receipt_no'=>$result->receipt_no])->get();
                foreach($service_carts as $service_cart)
                {
                    if($service_cart->cancellation_date==null)
                    {
                        $flag=1;
                    }
                    else
                    {
                        $flag=0;
                    }
                }
                
                if($result->cancellation_receipt_no!=null)
                {
                        
                }
                else
                {
                    $service = DB::table('ipd_service_carts')->select('status','receipt_no','service_master_id','order_id','request_id','ipid')->where(['receipt_no'=>$result->receipt_no])->first();
                    if($flag==1)
                    {
                        $ipid = str_replace('/','_',$result->ipid);
                        $replace_request_no = str_replace('/','_',$result->request_id);
                        if($result->service_status==1)
                        {
                            $request_no = '';
                            $service_name = get_service_master_code($service->service_master_id)->service_name;
                            $edit = '';
                            $print = '<a target="blank" href="'.$result->ipid.'/ipd-services-receipt/'.$replace_request_no.'" class="btn btn-info m-r-20">Print</a>';
                            $delete = '<button type="submit" class="btn btn-info m-r-20">Delete</button>';
                        }
                        if($result->service_status==2)
                        {
                            $request_no = $result->request_id;
                            $service_name = '';
                            $edit = '<button type="submit" class="btn btn-info m-r-20">Edit</button>';
                            $print = '<a target="blank" href="'.$ipid.'/ipd-services-receipt/'.$replace_request_no.'" class="btn btn-info m-r-20">Print</a>';
                            $delete = '';
    
                        }
                        $output .= '
                            <tr class="odd gradeX" id="row-'.$service->order_id.'">
                                <td>'.$i++.'</td>
                                <td>'.$request_no.'</td>
                                <td>'.$service_name.'</td>
                                <td>'.$result->user_name.'</td>
                                <td>'.substr($result->created_at,0,10).'</td>
                                <td>
                                    '.$print.'
                                    <form method="post" class="'.url('ipd/ipd-services-receipt').'">
                                    <input type="hidden" name="_token" value="'.csrf_token().'" />
                                    <input type="hidden" name="ipd_service_id" value="'.$result->id.'">
                                    <input type="hidden" name="ipd_receipt_no" value="'.$result->receipt_no.'">
                                    
                                    </form>
                                </td>
                                <td nowrap="nowrap">
                                    <form method="post" class="get_ipd_service_cart_by_service_receipt_no">
                                    <input type="hidden" name="_token" value="'.csrf_token().'" />
                                    <input type="hidden" name="ipd_service_id" value="'.$result->id.'">
                                    '.@$edit.'
                                    </form>
                                    
                                </td>
                                <td nowrap>
                                    <form method="get" class="cancel_ipd_cart_service_by_order_id">
                                        <input type="hidden" name="_token" value="'.csrf_token().'" />
                                        <input type="hidden" name="order_id" value="'.$service->order_id.'">
                                        '.@$delete.'
                                    </form>
                                </td>
                            </tr>
                        ';
                    }
                }
            }
            else
            {
            $output .= '
                    <tr class="odd gradeX">
                        <td colspan="8">
                            No Service added yet !!!
                        </td>
                    </tr>
                ';
            }
            $output .= '</tbody>
            </table>';

            $response = [
                'status'=>200,
                'table_data' =>$output,
               
            ];
        } 
        return json_encode($response);

    }
    function ipd_package_details(Request $request)
    {
        $data = $request->all();
        
        $results = IpdTpaPacakageCart::where(['uhid'=>$data['member_code'],'ipid'=>$data['ipid'],'status'=>1])->get();
        if($results)
        {
            $output = '';
            $output .= '
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Sr No</th>
                        <th> Package </th>
                        <th> Total Amt </th>
                        <th> Created At</th>
                        <th> User</th>
                        <th> Print</th>
                        <th> Delete</th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=1;
            if(count($results)>0)
            foreach($results as $result)
            {
                // onclick="return confirm('Are you sure?')"
                $print_url = url('ipd/'.$result->bill_no.'/ipd-package-receipt/');
                $print = '<a target="blank" href="'.$print_url.'" class="btn btn-info m-r-20">Print</a>';
        
            $output .= '
                        <tr class="odd gradeX">
                            <td>'.$i++.'</td>
                            <td>'.$result->mediclaim_surgical_package_name.'</td>
                            <td>'.number_format($result->package_price).'</td>
                            <td>'.substr($result->created_at,0,10).'</td>
                            <td>'.$result->created_by_name.'</td>
                            <td> '.$print.'</td>
                            <td>
                                <button 
                                    type="button" 
                                    class="btn btn-info m-r-20 delete-pkg-btn" 
                                    data-bill="'.$result->bill_no.'" 
                                    data-id="'.$result->id.'"
                                    data-url="'.url('ipd/'.$result->bill_no.'/ipd-package-delete/'.$result->id).'">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    ';
            }
            else
            {
            $output .= '
                    <tr class="odd gradeX">
                        <td colspan="8">
                            No Package added yet !!!
                        </td>
                    </tr>
                ';
            }
            $output .= '</tbody>
            </table>';
            $response = [
                'status'=>200,
                'table_data' =>$output,
               
            ];
        } 
        return json_encode($response);
    }
    function get_ipd_service_cart_by_service_receipt_no(Request $request)
    {
        if($post_data = $request->all())
        {
            $ipd_service = IPD_service::where(['id'=>$post_data['ipd_service_id']])->first();
            $results = IPD_service_cart::where(['receipt_no'=>$ipd_service->receipt_no])->get();
            if($results)
            {
                $output = '';
                $output .= '
                <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                    <table class="table table-striped table-hover full-width">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap>Sr No</th>
                            <th nowrap> Company </th>
                            <th nowrap> Billing Head </th>
                            <th nowrap> Service Head </th>
                            <th nowrap> Service </th>
                            <th nowrap> Doctor </th>
                            <th nowrap> Charge</th>
                            <th nowrap>Quantity</th>
                            <th nowrap>Net Charge</th>
                            <th nowrap>Date & Time</th>
                            <th nowrap>Action</th>
                        </tr>
                    </thead>
                    <tbody id="cart_tbody">
                ';
                $i=1;
                if(count($results)>0)
                foreach($results as $result)
                {
                    if($result->cancellation_date==null)
                    {
                    $checkCancelled = '
                                <form method="get" class="cancel_ipd_cart_service_by_order_id">
                                <input type="hidden" name="_token" value="'.csrf_token().'" />
                                <input type="hidden" name="order_id" value="'.$result->order_id.'">
                                <button type="hidden" class="btn btn-info m-r-20">Edit</button>
                                <button type="submit" class="btn btn-info m-r-20">Delete</button>
                                </form>
            
                    ';
                    }
                    else
                    {
                        $checkCancelled = "Service Deleted";
                    }

                    if($result->status==1){
                    $output .= '
                        <tr class="odd gradeX">
                            <td nowrap>'.$i++.'</td>
                            <td nowrap>'.get_company_by_id($result->company_id)->credit_compay.'</td>
                            <td nowrap>'.get_billing_head($result->billing_head_id)->name.'</td>
                            <td nowrap>'.get_service_head($result->service_head_id)->name.'</td>
                            <td nowrap>'.get_service_master_code($result->service_master_id)->service_name.'</td>
                            <td nowrap>'.get_member_by_code($result->doctor_code)->first_name.' '.get_member_by_code($result->doctor_code)->middle_name.' '.get_member_by_code($result->doctor_code)->middle_name.'</td>
                            <td nowrap>'.$result->service_charge.'</td>
                            <td nowrap>'.$result->qunatity.'</td>
                            <td nowrap>'.$result->ipd_service_charge.'</td>
                            <td nowrap>'.$result->created_at.'</td>
                             <td nowrap>'.$checkCancelled.'</td>
                        </tr>
                    ';
                } }
                else
                {
                $output .= '
                        <tr class="odd gradeX">
                            <td colspan="8">
                                No Service added yet !!!
                            </td>
                        </tr>
                    ';
                }
                $output .= '</tbody>
                </table>
                </div>';
                $response = [
                    'status'=>200,
                    'table_data' =>$output,
                
                ];
            } 
            return json_encode($response);
        }
    }
    function store_balane_in_ipd_payment(Request $request)
    { 
        if($post_data = $request->all())
        {
            if(true)
            // if($post_data['pay_amt']>0)
            {
                $receipt_status = 1;
                $ipid = @$post_data['ipid'];
                $uhid = @$post_data['uhid'];
                $user_hosp_wallet = Auth()->User()->hospital_wallet_balance;
                ##########   get ipd consulation from hospital controller
                $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $uhid);
                $payment_status_flag = 0;
                
                $tds_amount = ($post_data['pay_amt'] * $post_data['ipd_tds_percent'])/100;
                ##########  if write of amount is less then 0 then make write off transaction
                if($post_data['bill_clarance_status']=='success')
                {
                    $total_due_amount = $ipd_bill_transaction_detail['totalDueAmount'] - $post_data['write_of_amount'];
                    $ipd_consult_tds_on_due_amt = ($ipd_bill_transaction_detail['totalDueAmount'] * $post_data['ipd_tds_percent'])/100;
                    $total_due_amount = round($total_due_amount - $ipd_consult_tds_on_due_amt);

                    $data['module'] = 'IPD';
                    $data['uhid'] = $uhid;
                    $data['opid_ipid'] = $ipid;
                    $data['company_id'] = $ipd_consultation->company_id;
                    $data['write_off_amt'] = $post_data['write_of_amount'];
                    $data['out_standing_amount'] = $ipd_bill_transaction_detail['totalDueAmount'];
                    $data['payment_receive'] = $post_data['pay_amt'];
                    $data['tds_percent'] = $post_data['ipd_tds_percent'];
                    $data['tds_amount'] = $ipd_consult_tds_on_due_amt;
                    $data['bill_clarance_status'] = $post_data['bill_clarance_status'];
                    HospitalController::store_hospital_write_off($data);
                }
                // $post_data['pay_amt'] = $post_data['pay_amt'] - $tds_amount;
                if($post_data['payment_type']=='payment')
                {
                    $post_data['pay_amt'] = $post_data['pay_amt'];
                    $balance_amt = $ipd_wallet_balance - $post_data['pay_amt'];
                    $credit_amt = $post_data['pay_amt'];
                    $debit_amt = 0;
                    $hospital_balance = $user_hosp_wallet + $post_data['pay_amt'];
                    $return_msg = 'Balance Added successfully.';
                    $transaction_type = 'credit';
                    $reason = 'Add Balance';
                    $remarks = 'Add Balance';
                    $totalIpdPayment = $ipd_consultation->total_ipd_payment + $credit_amt;
                    $totalIpdRefund = $ipd_consultation->total_ipd_refund;
                    $payment_status_flag = 1;
                }
                if($post_data['payment_type']=='refund')
                {
                    $balance_amt = $ipd_wallet_balance + $post_data['pay_amt'];
                    $credit_amt = 0;
                    $debit_amt = $post_data['pay_amt'];
                    $hospital_balance = $user_hosp_wallet - $post_data['pay_amt'];
                    $return_msg = 'Balance refund successfully.';
                    $transaction_type = 'debit';
                    $reason = 'Refund Balance';
                    $remarks = 'Refund Balance';
                    $totalIpdPayment = $ipd_consultation->total_ipd_payment;
                    $totalIpdRefund = $ipd_consultation->total_ipd_refund + $debit_amt;
                    if($ipd_bill_transaction_detail['totalPaidAmount'] - $ipd_bill_transaction_detail['totalRefundAmount'] < $post_data['pay_amt'])
                    {
                        $payment_status_flag = 0;
                    }
                    else
                    {
                        $payment_status_flag = 1;
                    }
                }
                if($payment_status_flag==1)
                {
                    ##########  insert data in ipd transaction table
                    if($post_data['pay_amt']>0)
                    {
                        $receipt_no = get_hospital_receipt_last_insert_row();//global_hospital_receipt_no();
                    }
                    else
                    {
                        $receipt_status = 0;
                        $receipt_no = $recpt_no = get_today_order_id('IPD/PAY/REC', 'ipd_transactions');
                    }
                    
                    $billNo = $ipd_consultation->appointment_number;
                    $ipd_payment_tds_percent = $post_data['ipd_tds_percent'];
                    $credit_amount = $credit_amt;
                    $debit_amount = $debit_amt;
                    $balance_amt = $balance_amt;
                    $payment_mode = $post_data['payment_mode'];
                    $bank_id = $post_data['bank_id'];
                    $cheque_date = $post_data['cheque_date'];
                    $check_number = $post_data['check_number'];
                    $online_payment_type_id = ($post_data['online_payment_type_id']) ? $post_data['online_payment_type_id'] : $post_data['upi_online_payment_type_id'];
                    $online_card_number = $post_data['online_card_number'];
                    $online_bank_id = $post_data['online_bank_id'];
                    $online_reference_no = ($post_data['online_reference_no']) ? $post_data['online_reference_no'] : $post_data['upi_number'];
                    $status = 1;
                    HospitalController::insert_ipd_transactions($receipt_no, $uhid,$ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode ,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status,$billNo,$ipd_payment_tds_percent);
                    ########## update hospital receipt no
                    if($post_data['pay_amt']>0)
                    {
                        update_hospital_receipt_no();
                    }
                    
                    ########## update ipd wallet balance
                    $up_ipd['ipd_wallet_balance'] = $balance_amt;
                    $up_ipd['total_ipd_payment'] = $totalIpdPayment;
                    $up_ipd['total_ipd_refund'] = $totalIpdRefund;
                    $up_ipd['write_of_amount'] = $ipd_consultation->write_of_amount + $post_data['write_of_amount'];

                    HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                    ##########  insert data in hospital transactions ##########
                    ########## variable for hospital transactions
                    $order_receipt_no = $receipt_no;
                    $department_id = $ipd_consultation->department_id;
                    $order_mode = 'IPD';
                    $order_type = 'IPD Payment';
                    $credit = $credit_amt;
                    $debit = $debit_amt;
                    $balance = $hospital_balance;
                    $remarks = 'Add Balance.';
                    $hospital_controller = new HospitalController;
                    $hospital_controller->hospital_transaction($order_receipt_no,$department_id,$uhid,$ipid,$order_mode,$order_type,$transaction_type,$credit,$debit,$balance,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no,$remarks,$billNo);
                    ########## update user hospital wallet
                    $paid_amount = $post_data['pay_amt'];
                    $hospital_controller->user_hospital_balance($payment_mode, $transaction_type, $paid_amount);
                    // $hospital_controller->user_hospital_wallet($balance);
                    $response = [
                        'status'=>200,
                        'receipt_no' => $receipt_no,
                        'msg' => $return_msg,
                        'receipt_status'=>$receipt_status,
                        "ipid"=>str_replace("/","_",$ipid),
                    ];
                }
                else
                {
                    $response = [
                        'status'=>201,
                        'receipt_no' => '',
                        'msg' => "Invalid ".$post_data['payment_type']." Amount",
                    ];
                }
            }
            else
            {
                $response = [
                    'status'=>201,
                    'receipt_no' => '',
                    'msg' =>'Invalid Paid Amount'
                ];
            }
            return json_encode($response);   
        }
    }
    function ipd_payment_receipt(Request $request,$receipt_no,$id='')
    {
        $page_data = get_current_page_data();
        if($id)
        {
            $transaction = IPD_transaction::where(['ipid'=>str_replace("_","/",$id),'receipt_no'=>$receipt_no])->first();
            if($transaction)
            {
                $transaction = $transaction;
            }
            else
            {
                $transaction = IPD_transaction::where(['id'=>$id,'receipt_no'=>$receipt_no])->first();
            }
        }
        else
        {
            $transaction = IPD_transaction::where(['receipt_no'=>$receipt_no])->first();    
        }
        
        $result = IPD_Consultation::where(['ip_id'=>$transaction->ipid])->first();
        return view('ipd/ipd_payment_receipt',['result'=>$result,'transaction'=>$transaction,'page_data'=>$page_data]);
    }
    function ipd_services(Request $request)
    {
        // $this->update_bed_master($bed_id, $update_data);
        // $this->hospital_controller->store_data_in_hospital_service_transactions($data);
        $page_data = array("page_title" => "IPD Services", "page_url" => "opd/opd-services",'store_url'=>'store-ipd-services');
        $results = (new IPD_Consultation)->getIpdPatientWithOtherDetails();
        return view('ipd/ipd_services',['results'=>$results,'page_data'=>$page_data]);
    }
    function ipd_manual_services(Request $request,$ipid, $type='')
    {
        
        $ipid = str_replace('_', '/', $ipid);
        $page_data = array("page_title" => "IPD Services", "page_url" => "opd/opd-services",'store_url'=>'store-ipd-services');
        $results = IPD_Consultation::where(['ip_id'=>$ipid])->first();
        $page_data['billing_heads'] = DB::table('billing_head_masters')->select('id','name')->where(['status'=>1])->get();
        $page_data['service_heads'] = DB::table('service_heads')->select('id','name')->where(['status'=>1])->get();
        $page_data['doctors'] = DB::table('members')->where(['status'=>1,'member_role'=>1])->get();
        $page_data['manualService'] = IpdManualService::getActiveServicesWithCartsByIpid($results->id);
        return view('ipd/ipd_manual_services',['results'=>$results,'page_data'=>$page_data,'type'=>$type]);
    }
    public function store_ipd_manual_services(Request $request)
    {
        $validated = $request->validate([
            'ipid' => 'required|exists:ipd_consultations,ip_id',
            'services' => 'required|array|min:1',
            // 'services.*.billing_head_id' => 'required|integer|exists:billing_head_masters,id',
            // 'services.*.service_head_id' => 'required|integer|exists:service_heads,id',
            // 'services.*.service_name' => 'required|string|max:255',
            // 'services.*.doctor_code' => 'nullable|integer|exists:members,id', // if doctor is required remove nullable
            // 'services.*.charge' => 'required|numeric|min:0',
            // 'services.*.quantity' => 'required|integer|min:1',
        ]);
        // print_r($validated); die();
        try {
            $manualService = IpdManualService::create([
                'ipd_consult_id' => get_ipd_consultations_selected_row_by_ipid($validated['ipid'])->id,
                'status' => 0,
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['services'] as $srv) {
                IpdManualServiceCart::create([
                    'ipd_manual_service_id' => $manualService->id,
                    'billing_head_id' => $srv['billing_head_id'],
                    'service_head_id' => $srv['service_head_id'],
                    'service_name' => $srv['service_name'],
                    'service_code' => $srv['service_code'],
                    'doctor_id' => get_member_selected_rows_by_member_code($srv['doctor_code'])->id ?? null,
                    'service_charge' => $srv['charge'],
                    'quantity' => $srv['quantity'],
                    'created_at'            => !empty($srv['back_date'])
                                                ? \Carbon\Carbon::createFromFormat('d-m-Y', $srv['back_date'])->startOfDay()
                                                : now(),
                ]);
            }

            return response()->json(['status' => true, 'message' => 'Services stored successfully']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }
    public function delete_manual_services(Request $request): JsonResponse
    {
        $id = $request->post('id');
        $type = $request->post('type'); // 'main' or 'cart'
        $status = 3; // default to 0 if not provided

        if (!$id || !$type) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data.'
            ]);
        }

        try {
            // Determine the model based on type
            if ($type === 'main') {
                $model = IpdManualService::find($id);
            } elseif ($type === 'cart') {
                $model = IpdManualServiceCart::find($id);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid service type.'
                ]);
            }

            if (!$model) {
                return response()->json([
                    'success' => false,
                    'message' => 'Service not found.'
                ]);
            }

            // Update status
            $model->status = $status;

            // 🔁 Additional fields based on model type
            if ($type === 'main') {
                // If approving the main service
                $model->approved_by = Auth()->User()->id;
                $model->approved_date = now();

                // Also update all related cart entries
                IpdManualServiceCart::where('ipd_manual_service_id', $model->id)
                    ->update([
                        'status'       => $status,
                        'cancelled_by' => Auth()->User()->id, // reset if needed
                        'cancelled_at' => now(),
                    ]);

            } elseif ($type === 'cart') {
                // If cancelling a cart item
                $model->cancelled_by = Auth()->User()->id;
                $model->cancelled_at = now();
            }

            $model->save();

            return response()->json([
                'success' => true,
                'message' => 'Status and related information updated successfully.'
            ]);


            return response()->json([
                'success' => true,
                'message' => 'Service status updated successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong: ' . $e->getMessage()
            ]);
        }
    }
    
    function ipd_services_back_date_entry(Request $request)
    {
        // $this->update_bed_master($bed_id, $update_data);
        // $this->hospital_controller->store_data_in_hospital_service_transactions($data);
        $page_data = array("page_title" => "IPD Services", "page_url" => "opd/opd-services",'store_url'=>'store-ipd-services');
        $results = MasterIPDController::get_admitted_patient_by_user_type();
        return view('ipd/ipd_services_back_date_entry',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_ipd_service_chages(Request $request)
    {
        $data = $request->all();
        $result = DB::table('soc_services')->where(['company_id'=>$data['ipd_company_id'],'billing_head_id'=>$data['ipd_billing_head_id'],'service_head_id'=>$data['ipd_service_head_id'],'service_master_id'=>$data['ipd_service_id'],'ward_id'=>$data['ipd_patient_ward_master_id']])->first();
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
    ##########  function for get ipd service charge & details
    function get_ipd_service_details(Request $request)
    {
        $data = $request->all();
        
        // Get IPD consultation details
        $ipd_cons = IPD_Consultation::select('ip_id', 'company_id', 'member_code')
            ->where(['ip_id' => $data['ipid']])
            ->first();
        
        if (!$ipd_cons) {
            return json_encode([
                'status' => 404,
                'data' => '',
                'msg' => 'IPD consultation not found'
            ]);
        }

        $company_id = $ipd_cons->company_id;
        
        // Get service head and billing head
        $service_head = DB::table('service_heads')
            ->where(['id' => $data['service_head_id']])
            ->first();
        
        if (!$service_head) {
            return json_encode([
                'status' => 404,
                'data' => '',
                'msg' => 'Service head not found'
            ]);
        }
        
        $billing_head = DB::table('billing_head_masters')
            ->where(['id' => $service_head->billing_head_id])
            ->first();
        
        if (!$billing_head) {
            return json_encode([
                'status' => 404,
                'data' => '',
                'msg' => 'Billing head not found'
            ]);
        }
        
        // Get SOC service master discount
        $soc_service_master_discount = DB::table('soc_service_master_discounts')
            ->where([
                'company_id' => $ipd_cons->company_id,
                'billing_head_id' => $billing_head->id,
                'service_head_id' => $service_head->id,
                'service_master_id' => $data['service_master_id'],
                'ward_master_id' => $data['sub_ward_id']
            ])
            ->first();
        
        // Get SOC service charges
        $result = DB::table('soc_services')
            ->where([
                'company_id' => $company_id,
                'billing_head_id' => $billing_head->id,
                'service_head_id' => $service_head->id,
                'service_master_id' => $data['service_master_id'],
                'ward_id' => $data['sub_ward_id']
            ])
            ->first();
        
        $serviceCharge = null;
        
        // If result not found or charge is empty, try with dependent company
        if (!$result || empty($result->soc_charge) || $result->soc_charge == 0) {
            $company = get_company_by_id($ipd_cons->company_id);
            
            if ($company && !empty($company->dependent)) {
                $company_id = $company->dependent;
                $result = DB::table('soc_services')
                    ->where([
                        'company_id' => $company_id,
                        'billing_head_id' => $billing_head->id,
                        'service_head_id' => $service_head->id,
                        'service_master_id' => $data['service_master_id'],
                        'ward_id' => $data['sub_ward_id']
                    ])
                    ->first();
            }
        }
        
        // Set service charge
        if ($result && !empty($result->soc_charge)) {
            $serviceCharge = $result->soc_charge;
        }
        
        // If still no valid charge found
        if (empty($serviceCharge)) {
            return json_encode([
                'status' => 404,
                'data' => '',
                'msg' => 'Service charge not found'
            ]);
        }
        
        // If discount not found or empty, try with dependent company
        if (!$soc_service_master_discount || empty($soc_service_master_discount->discount_type)) {
            $company = get_company_by_id($ipd_cons->company_id);
            
            if ($company && !empty($company->dependent)) {
                $dependent_company_id = $company->dependent;
                $soc_service_master_discount = DB::table('soc_service_master_discounts')
                    ->where([
                        'company_id' => $dependent_company_id,
                        'billing_head_id' => $billing_head->id,
                        'service_head_id' => $service_head->id,
                        'service_master_id' => $data['service_master_id'],
                        'ward_master_id' => $data['sub_ward_id']
                    ])
                    ->first();
            }
        }
        
        // Calculate net charge with discount
        $discount_amt = 0;
        $net_soc_charge = $serviceCharge;
        
        if ($soc_service_master_discount && !empty($soc_service_master_discount->discount_type)) {
            if ($soc_service_master_discount->discount_type == 'percent') {
                $discount_amt = ($serviceCharge * $soc_service_master_discount->discount_amt) / 100;
                $net_soc_charge = $serviceCharge - $discount_amt;
            } elseif ($soc_service_master_discount->discount_type == 'fixed') {
                $discount_amt = $soc_service_master_discount->discount_amt;
                $net_soc_charge = $serviceCharge - $discount_amt;
            }
        }
        
        $send_data = [
            'service_head_name' => $service_head->name,
            'service_head_id' => $service_head->id,
            'billing_head_name' => $billing_head->name,
            'billing_head_id' => $billing_head->id,
            'soc_service_charge' => $serviceCharge,
            'net_soc_charge' => $net_soc_charge,
            'discount_amt' => $discount_amt
        ];
        
        return json_encode([
            'status' => 200,
            'data' => $send_data,
            'service_charge' => $serviceCharge,
            'msg' => 'Valid data'
        ]);
    }
    function get_ipd_service_details_old(Request $request)
    {
        $data = $request->all();
        $ipd_cons = IPD_Consultation::select('ip_id','company_id','member_code')->where(['ip_id'=>$data['ipid']])->first();
        // $company = get_company_by_id($ipd_cons->company_id);
        // if($company->dependent==NULL || $company->dependent=='')
        // {
        //     $company_id = $ipd_cons->company_id;
        // }
        // else
        // {
        //     $company_id = $company->dependent;
        // }

        $company_id = $ipd_cons->company_id;
        $service_head = DB::table('service_heads')->where(['id'=>$data['service_head_id']])->first();
        $billing_head = DB::table('billing_head_masters')->where(['id'=>$service_head->billing_head_id])->first();
        
        ########## get soc service master discount
        $soc_service_master_discount = DB::table('soc_service_master_discounts')->where(['company_id'=>$ipd_cons->company_id,'billing_head_id'=>$billing_head->id,'service_head_id'=>$service_head->id,'service_master_id'=>$data['service_master_id'],'ward_master_id'=>$data['sub_ward_id']])->first();
        ########## get soc service charges

        $result = DB::table('soc_services')->where(['company_id'=>$company_id,'billing_head_id'=>$billing_head->id,'service_head_id'=>$service_head->id,'service_master_id'=>$data['service_master_id'],'ward_id'=>$data['sub_ward_id']])->first();
        if($result->soc_charge==null || $result->soc_charge=='' || $result->soc_charge==0)
        {
            $company = get_company_by_id($ipd_cons->company_id);
            $company_id = $company->dependent;
            $result = DB::table('soc_services')->where(['company_id'=>$company_id,'billing_head_id'=>$billing_head->id,'service_head_id'=>$service_head->id,'service_master_id'=>$data['service_master_id'],'ward_id'=>$data['sub_ward_id']])->first();
            $serviceCharge = @$result->soc_charge;
        }
        else
        {
            $serviceCharge = @$result->soc_charge;
        }
        
        if(@$soc_service_master_discount->discount_type==null || $soc_service_master_discount->discount_type=='')
        {
            $net_soc_charge = @$serviceCharge;
        }
        else
        {
            if(@$soc_service_master_discount->discount_type=='percent')
            {
                $discount_amt = ($serviceCharge * @$soc_service_master_discount->discount_amt)/100;
                $net_soc_charge = $serviceCharge - $discount_amt;
            }
            if(@$soc_service_master_discount->discount_type=='fixed')
            {
                $discount_amt = @$soc_service_master_discount->discount_amt;
                $net_soc_charge = $serviceCharge - $discount_amt;
            }
        }

        $send_data = [
            'service_head_name' => $service_head->name,
            'service_head_id'=> $service_head->id,
            'billing_head_name'=> $billing_head->name,
            'billing_head_id' =>$billing_head->id,
            'soc_service_charge'=>@$serviceCharge,
            'net_soc_charge'=>$net_soc_charge,
        ];
        if($result)
        {
            $response = [
                'status'=>200,
                'data'=>$send_data,
                'service_charge'=>$serviceCharge,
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
    function store_ipd_service_data_in_session_old(Request $request)
    {
        
        $post_data = $request->all();
        $patient = get_patlent_selected_rows_by_patient_code($post_data['ipd_cart_uhid']);

        if($patient->patient_type!=Auth()->User()->user_type)
        {
            $response = [
                'status'=>201,
                'msg'=>"Invalid User Type, Patient Type is ".$patient->patient_type." and User Type is ".Auth()->User()->user_type
            ];
            return $response; die();
        }
        if($post_data['service_type']=='mediclaim')
        {
            if($ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id'))
            {
                $ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id');
            }
            else
            {
                $ipd_mediclaim_service_session_id = $request->session()->put('ipd_mediclaim_service_session_id', 'M'.mt_rand(000,999).time());
                $ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id');
            }
        }
        else
        {
            if($ipd_service_session_id = $request->session()->get('ipd_service_session_id'))
            {
                $ipd_service_session_id = $request->session()->get('ipd_service_session_id');
            }
            else
            {
                $ipd_service_session_id = $request->session()->put('ipd_service_session_id', 'S'.mt_rand(00000000,99999999));
                $ipd_service_session_id = $request->session()->get('ipd_service_session_id');
            }
        }
        
        // check ipd service date
        $service_date = '';
        if(@$post_data['ipd_service_date'] == true)
        {
            $time = date('H:i:s');
            $service_date = date("Y-m-d $time", strtotime($post_data['ipd_service_date']));//$post_data['ipd_service_date'];
        }
        else
        {
            $service_date = date('Y-m-d H:i:s');
        }
        // get current date with time
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d"))); 
        // get service master row
        $service_row = get_service_master($post_data['service_id']);
        // get today ipd service row with join ipd service master
        $get_ipd_service_cart_today_row = DB::table('ipd_service_carts')
                                          ->join('service_masters','ipd_service_carts.service_master_id','=','service_masters.sm_code')
                                          ->where(['uhid'=>$post_data['ipd_cart_uhid'],'ipid'=>$post_data['ipd_cart_ipid'],'ipd_service_carts.company_id'=>$post_data['ipd_company_id'],'ipd_service_carts.billing_head_id'=>$post_data['billing_head_id'],'ipd_service_carts.service_head_id'=>$post_data['service_head_id'],'ipd_service_carts.service_master_id'=>$service_row->sm_code,'ipd_service_carts.status'=>1])->whereBetween('ipd_service_carts.created_at',[$from_date,$to_date])->first();
        // check ipd service cart row already inserted or not
        $ipd_cart_qry = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_service_session_id,'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_id']])->first();
        // if ipd cart row is true or ipd service cart row inseration mode is single then reject
        if($ipd_cart_qry==true || $get_ipd_service_cart_today_row->inseration_mode=='single')
        {
            $response = [
                'status'=>201,
                'msg'=>'Services already Inserted.'
            ];
        }
        else
        {
            if($post_data['net_ipd_service_charge']<0 || $post_data['net_ipd_service_charge']=='')
            { 
                $response = [
                    'status'=>202,
                    'msg'=>'Please Enter Valid Service Charge.'
                ];     
            }
            else
            {
                // if all condition is false then insert data
                $db = new IPD_service_session_cart;
                $db->session_id = ($ipd_mediclaim_service_session_id) ? $ipd_mediclaim_service_session_id : $ipd_service_session_id;
                $db->uhid = $post_data['ipd_cart_uhid'];
                $db->ipid = $post_data['ipd_cart_ipid'];
                $db->company_id = $post_data['ipd_company_id'];
                $db->billing_head_id = $post_data['billing_head_id'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_master_id = $post_data['service_id'];
                $db->ward_master_id = $post_data['ipd_patient_ward_master_id'];
                $db->doctor_code = $post_data['doctor_code'];
                $db->qunatity = $post_data['quantity'];
                $db->discount_percent = NULL;
                $db->discount_amount = 0;
                $db->service_charge = round($post_data['ipd_service_charge']);
                $db->ipd_service_charge = round($post_data['net_ipd_service_charge']);
                $db->timestamp = time();
                $db->created_at = $service_date;
                $db->updated_at = $service_date;
                $db->save();
                $response = [
                    'status'=>200,
                    'msg'=>'Services Added successfully.'
                ];
            }
        }
        return json_encode($response);
    }
    function store_ipd_service_data_in_session(Request $request)
    {   
        $post_data = $request->all();
        $patient = get_patlent_selected_rows_by_patient_code($post_data['ipd_cart_uhid']);
        
        $serviceMasterRow = get_service_master($post_data['service_id']);
       
        $reqOt = (new Ot_request_ot_booking)->get_requested_ot_by_uhid_ipid($post_data['ipd_cart_uhid'],$post_data['ipd_cart_ipid'],$post_data['ipd_company_id'],$post_data['service_head_id'],$serviceMasterRow->sm_code,$post_data['ipd_patient_ward_master_id']);
        
        if($reqOt==true)
        {
            $response = [
                'status'=>202,
                'msg'=>'This service is already booked in the OT.'
            ];
            
            return json_encode($response); die();
        }

        if($patient->patient_type!=Auth()->User()->user_type)
        {
            $response = [
                'status'=>201,
                'msg'=>"Invalid User Type, Patient Type is ".$patient->patient_type." and User Type is ".Auth()->User()->user_type
            ];
            return $response; die();
        }
        if($post_data['service_type']=='mediclaim')
        {
            if($ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id'))
            {
                $ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id');
            }
            else
            {
                $ipd_mediclaim_service_session_id = $request->session()->put('ipd_mediclaim_service_session_id', 'M'.mt_rand(000,999).time());
                $ipd_mediclaim_service_session_id = $request->session()->get('ipd_mediclaim_service_session_id');
            }
        }
        else
        {
            if($ipd_service_session_id = $request->session()->get('ipd_service_session_id'))
            {
                $ipd_service_session_id = $request->session()->get('ipd_service_session_id');
            }
            else
            {
                $ipd_service_session_id = $request->session()->put('ipd_service_session_id', 'S'.mt_rand(00000000,99999999));
                $ipd_service_session_id = $request->session()->get('ipd_service_session_id');
            }
        }
        
        // check ipd service date
        $service_date = '';
        if(@$post_data['ipd_service_date'] == true)
        {
            $time = date('H:i:s');
            $service_date = date("Y-m-d $time", strtotime($post_data['ipd_service_date']));//$post_data['ipd_service_date'];
        }
        else
        {
            $service_date = date('Y-m-d H:i:s');
        }
        // get current date with time
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d"))); 
        // get service master row
        $service_row = get_service_master($post_data['service_id']);
        // get today ipd service row with join ipd service master
        $get_ipd_service_cart_today_row = DB::table('ipd_service_carts')
                                          ->join('service_masters','ipd_service_carts.service_master_id','=','service_masters.sm_code')
                                          ->where(['uhid'=>$post_data['ipd_cart_uhid'],'ipid'=>$post_data['ipd_cart_ipid'],'ipd_service_carts.company_id'=>$post_data['ipd_company_id'],'ipd_service_carts.billing_head_id'=>$post_data['billing_head_id'],'ipd_service_carts.service_head_id'=>$post_data['service_head_id'],'ipd_service_carts.service_master_id'=>$service_row->sm_code,'ipd_service_carts.status'=>1])->whereBetween('ipd_service_carts.created_at',[$from_date,$to_date])->first();
        // check ipd service cart row already inserted or not
        $ipd_cart_qry = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_service_session_id,'billing_head_id'=>$post_data['billing_head_id'],'service_head_id'=>$post_data['service_head_id'],'service_master_id'=>$post_data['service_id']])->first();
        // if ipd cart row is true or ipd service cart row inseration mode is single then reject
        if($ipd_cart_qry==true || $get_ipd_service_cart_today_row->inseration_mode=='single')
        {
            $response = [
                'status'=>201,
                'msg'=>'Services already Inserted.'
            ];
        }
        else
        {
            if(false)
            //if($post_data['net_ipd_service_charge']<=0 || $post_data['net_ipd_service_charge']=='')
            { 
                $response = [
                    'status'=>202,
                    'msg'=>'Please Enter Valid Service Charge.'
                ];     
            }
            else
            {
                // if all condition is false then insert data
                $db = new IPD_service_session_cart;
                $db->session_id = ($ipd_mediclaim_service_session_id) ? $ipd_mediclaim_service_session_id : $ipd_service_session_id;
                $db->uhid = $post_data['ipd_cart_uhid'];
                $db->ipid = $post_data['ipd_cart_ipid'];
                $db->company_id = $post_data['ipd_company_id'];
                $db->billing_head_id = $post_data['billing_head_id'];
                $db->service_head_id = $post_data['service_head_id'];
                $db->service_master_id = $post_data['service_id'];
                $db->ward_master_id = $post_data['ipd_patient_ward_master_id'];
                $db->doctor_code = $post_data['doctor_code'];
                $db->qunatity = $post_data['quantity'];
                $db->discount_percent = NULL;
                $db->discount_amount = 0;
                $db->service_charge = round($post_data['ipd_service_charge']);
                $db->ipd_service_charge = round($post_data['net_ipd_service_charge']);
                $db->timestamp = time();
                $db->created_at = $service_date;
                $db->updated_at = $service_date;
                $db->save();
                $response = [
                    'status'=>200,
                    'msg'=>'Services Added successfully.'
                ];
            }
        }
        // $ipd_cart = Session::get('ipd_cart');
        // $ipd_cart[] = array(
        //     'session_id' => time(),
        //     'billing_head_id' => $post_data['billing_head_id'],
        //     'service_head_id' => $post_data['service_head_id'],
        //     'service_id' => $post_data['service_id'],
        //     'doctor_code' => $post_data['doctor_code'],
        //     'quantity' => $post_data['quantity'],
        //     'ipd_service_charge' => $post_data['ipd_service_charge'],
        //     'ipd_company_id' => $post_data['ipd_company_id'],
        //     'ipd_cart_uhid' => $post_data['ipd_cart_uhid'],
        //     'ipd_cart_ipid' => $post_data['ipd_cart_ipid'],
        // );
        // Session::put('ipd_cart', $ipd_cart);
        // $response = [
        //     'status'=>200,
        //     'msg'=>'Services Added successfully.'
        // ];
        return json_encode($response);
    }
    function remove_all_ipd_session_cart_service_by_session_id(Request $request)
    {
        $service_session_id = $request->session()->get('ipd_service_session_id');
        $package_session_id = $request->session()->get('package_session_id');
        IPD_service_session_cart::where(['session_id'=>$service_session_id])->delete();
        Ipd_package_session_cart::where(['session_id'=>$package_session_id])->delete();
        $response = [
            'status'=>200,
            'msg'=>'All service removed successfully.'
        ];
    }
    function remove_ipd_sesion_cart(Request $request)
    {
        $cart_id = $request->get('cart_id');
        $service_session_id = $request->session()->get('ipd_service_session_id');
        IPD_service_session_cart::where(['session_id'=>$service_session_id,'id'=>$cart_id])->delete();
        $response = [
            'status'=>200,
            'msg'=>'Services cart item remove successfully.'
        ];
        return json_encode($response);
    }
    function store_ipd_services(Request $request)
    {
        if($post_data = $request->all())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                // get patient details
                $patientQry = get_patient_by_patient_code($post_data['ipd_cart_uhid']);
                // get ipd addmission details
                $admissionQry = get_ipd_consultations_by_id($post_data['ipd_cart_ipid']);
                // get ipd services session cart details
                $ipd_service_session_id = Session::get('ipd_service_session_id');
                $ipd_cart_qry = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_service_session_id])->get();
                // get ipd patient company details
                $company_query = get_company_by_id($admissionQry->company_id);
                // get ipd mediclaim tpa tracker details
                $tpa_where_case['ipid'] = $admissionQry->ip_id;
                $tpa_where_case['cancel_status'] = 0;
                $tpa_column = array('ipid','estimate_amount','approved_amount','created_at');
                $tpa_tracker = get_row_with_where_condition_with_selected_column('mediclaim_tpa_trackers',$tpa_where_case,$tpa_column);
                // check company mediclaim status with tpa tracker status
                if(($company_query->mediclaim_status=='true' && $tpa_tracker==true) || $company_query->mediclaim_status=='false')
                {
                    $total_ipd_carts_in_array = $ipd_cart_qry->toArray();
                    $total_ipd_array_ipd_service_charge = array_sum(array_column($total_ipd_carts_in_array, 'ipd_service_charge'));
                    $total_ipd_array_service_charge = array_sum(array_column($total_ipd_carts_in_array, 'service_charge'));
                    $total_ipd_array_scheme_discount = $total_ipd_array_service_charge - $total_ipd_array_ipd_service_charge;
                    $net_ipd_array_service_charge = $total_ipd_array_service_charge - $total_ipd_array_scheme_discount;
                    $current_ipd_bill_details = $this->hospital_controller::get_ipd_current_ipd_bill_amount_by_ipid_uhid($admissionQry->ip_id,$admissionQry->member_code);
                    $total_ipd_bill_amount = $current_ipd_bill_details['totalHospitalServiceCharge'] + $current_ipd_bill_details['totalPharmacyCharge'] + $current_ipd_bill_details['totalPackageCharge'];
                    
                    // check tpa tracker status with estimate amount
                    if(($tpa_tracker==true && $tpa_tracker->estimate_amount > ($total_ipd_bill_amount + $net_ipd_array_service_charge)) || $tpa_tracker==false)
                    {
                        ##########  check hospital & pharmacy discount  ##########
                        $discount_status = $this->hospital_controller::get_opd_ipd_discount_status_by_id('IPD', $admissionQry->ip_id);
                        if($discount_status['hosital_discount']==true || $discount_status['pharmacy_discount']==true)
                        {
                            return $response = [
                                'status' => 207,
                                'msg'=> "Hospital or Pharmacy Discount Alredy Applied or Approved. Sorry your Can't Make any Service",
                                'other_url' =>'',
                            ];
                        }
                        else
                        {
                            if(count(@$ipd_cart_qry)>0)
                            {
                                
                                $total_amt = 0;
                                $billNo = $admissionQry->appointment_number;
                                $uhid = $post_data['ipd_cart_uhid'];
                                $ipid = $post_data['ipd_cart_ipid'];
                                $i = 0;
                                $link_module_status = 0;
                                $link_module_id='';
                                $link_module_name='';
                                $service_type = 'IPD';
                                $receipt_module_one = Auth()->User()->id.'REC'.time().mt_rand(000,999);
                                $receipt_module_two = Auth()->User()->id.'REC'.time().mt_rand(000,999);

                                $consult_short_type = ($patientQry->patient_type=='internal') ? "INT" : "EXT";
                                
                                $request_module_one = get_today_order_id('REQ/IPD/SER/'.$consult_short_type, 'request_sample_collections');
                                $request_module_two = get_today_order_id('REQ', 'request_sample_collections').'/'.time();//'REQ'.time().mt_rand(000,999);
                                $cart_service_discount_type = '';
                                $cart_service_discount_amount = 0;
                                ##########  check if patient is external or internal
                                foreach($ipd_cart_qry as $ipd_service_cart)
                                {
                                    $doctoryQry = get_member_by_code($ipd_service_cart->doctor_code);
                                    ##########  variable for insert data in ipd service cart.
                                    $link_module_id = get_service_head($ipd_service_cart->service_head_id)->link_services;
                                    $link_module_name = @get_link_modules_by_id($link_module_id)->name;
                                    $cart_order_id = time().$i++;
                                    if($link_module_id !='' && $link_module_name!='')
                                    {
                                        $link_module_status = 1;
                                        $recpt_no = $receipt_module_one;
                                        $request_id = $request_module_one;
                                        if($link_module_id==1)
                                        {
                                            $link_module_code = "Laboratory";
                                
                                        }
                                        // if link module is diagnostic
                                        if($link_module_id==2)
                                        {
                                            $link_module_code = "Diagnostic";
                                        }
                                        if($patientQry->patient_type=='external')
                                        {
                                            $total_amt += $ipd_service_cart->ipd_service_charge;
                                            $service_discount_type = 'percent';
                                            $service_discount_type_amount = 100;
                                            $cart_service_discount_type = 'percent';
                                            $cart_service_discount_type_amount = 100;
                                            $cart_service_discount_amount = $ipd_service_cart->ipd_service_charge;
                                            $service_discount_amount += $ipd_service_cart->ipd_service_charge;
                                        }
                                        if($patientQry->patient_type=='internal')
                                        {
                                            $total_amt += $ipd_service_cart->ipd_service_charge;
                                            $service_discount_type = '';
                                            $service_discount_type_amount = 0;
                                            $service_discount_amount = 0;
                                            $cart_service_discount_type = '';
                                            $cart_service_discount_type_amount = 0;
                                            $cart_service_discount_amount = 0;
                                        }
                                    }
                                    else
                                    {
                                        $recpt_no = $receipt_module_two.$i;
                                        $request_id = $request_module_two;
                                        if($patientQry->patient_type=='external')
                                        {
                                            $total_amt = $ipd_service_cart->ipd_service_charge;
                                            $cart_service_discount_type = 'percent';
                                            $cart_service_discount_type_amount = 100;
                                            $cart_service_discount_amount = $ipd_service_cart->ipd_service_charge;
                                        }
                                        if($patientQry->patient_type=='internal')
                                        {
                                            $total_amt = $ipd_service_cart->ipd_service_charge;
                                            $cart_service_discount_type = '';
                                            $cart_service_discount_type_amount = 0;
                                            $cart_service_discount_amount = 0;
                                        }
                                        ##########  insert data in ipd services table
                                        // make qr code for opd service
                                        $qr_code_name = time().mt_rand(00,99);
                                        $qrcode=$qr_code_name.'.png';
                                        $path= website_setting()->assets.'/qr_code/ipd_services/'.$qr_code_name.'.png';
                                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();

                                        $db_serv = new IPD_service;
                                        $db_serv->receipt_no = $recpt_no;
                                        $db_serv->request_id = $request_module_one;
                                        $db_serv->qr_code = $qrcode;
                                        $db_serv->uhid = $post_data['ipd_cart_uhid'];
                                        $db_serv->ipid = $post_data['ipd_cart_ipid'];
                                        $db_serv->discount_percent = $cart_service_discount_type_amount;
                                        $db_serv->discount_amount = $cart_service_discount_amount;
                                        $db_serv->total_amt = $total_amt;
                                        $db_serv->remarks = '';
                                        $db_serv->service_type = $patientQry->patient_type;
                                        $db_serv->center_code = Auth()->User()->center_code;
                                        $db_serv->user_id = Auth()->User()->id;
                                        $db_serv->user_name = Auth()->User()->name;
                                        $db_serv->service_status = 1;
                                        $db_serv->timestamp = time();
                                        $db_serv->save();
                                    }
                                    
                                    ##########  insert data in ipd services cart table
                                    $cart_db = new IPD_service_cart;
                                    $cart_db->receipt_no = $recpt_no;
                                    $cart_db->request_id = $request_module_one;
                                    $cart_db->order_id =  $cart_order_id;
                                    $cart_db->link_module_id = $link_module_id;
                                    $cart_db->link_module_name = $link_module_name;
                                    $cart_db->uhid = $ipd_service_cart->uhid;
                                    $cart_db->ipid = $ipd_service_cart->ipid;
                                    $cart_db->company_id = $ipd_service_cart->company_id;
                                    $cart_db->billing_head_id = $ipd_service_cart->billing_head_id;
                                    $cart_db->service_head_id = $ipd_service_cart->service_head_id;
                                    $cart_db->service_master_id = get_service_master($ipd_service_cart->service_master_id)->sm_code;
                                    $cart_db->ward_master_id = $ipd_service_cart->ward_master_id;
                                    $cart_db->doctor_code = $ipd_service_cart->doctor_code;
                                    $cart_db->qunatity = $ipd_service_cart->qunatity;
                                    $cart_db->discount_percent = $cart_service_discount_type_amount;
                                    $cart_db->discount_amount = $cart_service_discount_amount;
                                    $cart_db->service_charge = $ipd_service_cart->service_charge;
                                    $cart_db->ipd_service_charge = $ipd_service_cart->ipd_service_charge;
                                    $cart_db->service_type = $patientQry->patient_type;
                                    $cart_db->user_id = Auth()->User()->id;
                                    $cart_db->user_name = Auth()->User()->name;
                                    $cart_db->center_code = Auth()->User()->center_code;
                                    $cart_db->timestamp = time();
                                    $cart_db->created_at = $ipd_service_cart->created_at;
                                    $cart_db->updated_at = $ipd_service_cart->updated_at;
                                    $cart_db->save();
                                    ##########  insert data in hospital service transaction
                                    $data['patient_mode'] = $this->order_mode;
                                    $data['transaction_for'] = 'IPD Service';
                                    $data['transaction_for_type'] ='';
                                    $data['transaction_for_id'] = $cart_db->id;
                                    $data['transaction_for_no'] = $cart_order_id;
                                    $data['uhid_wpid'] = $ipd_service_cart->uhid;
                                    $data['ipid_opid'] = $ipd_service_cart->ipid;
                                    $data['title_id'] = $patientQry->title;
                                    $data['title_name'] = $patientQry->title;
                                    $data['first_name'] = $patientQry->first_name;
                                    $data['middle_name'] = $patientQry->middle_name;
                                    $data['last_name'] = $patientQry->last_name;
                                    $data['dob'] = $patientQry->dob;
                                    $data['days'] = $patientQry->days;
                                    $data['month'] = $patientQry->months;
                                    $data['year'] = $patientQry->years;
                                    $data['age'] = $patientQry->age;
                                    $data['email_id'] = $patientQry->email;
                                    $data['gender_id'] = $patientQry->gender_id;
                                    $data['gender_name'] = get_gender_by_id($patientQry->gender_id)->name;
                                    $data['marital_id'] = $patientQry->marital_id;
                                    $data['marital_name'] = get_maritals_by_id($patientQry->marital_id)->name;
                                    $data['occupation'] = $patientQry->occupation;
                                    $data['mobile_no'] = $patientQry->mobile;
                                    $data['company_id'] = $admissionQry->company_id;
                                    $data['company_name'] = get_company_by_id($admissionQry->company_id)->credit_compay;
                                    
                                    $data['department_id'] = $admissionQry->department_id;
                                    $data['department_name'] = get_hospital_sub_department_by_id($admissionQry->department_id)->name;
                                    $data['doctor_code'] = $ipd_service_cart->doctor_code;
                                    $data['doctor_name'] = get_member_by_code($ipd_service_cart->doctor_code)->fist_name.' '.get_member_by_code($ipd_service_cart->doctor_code)->middle.' '.get_member_by_code($ipd_service_cart->doctor_code)->last_name;
                                    $data['doctor_unit_id'] = $admissionQry->doctor_unit_id;
                                    $data['doctor_unit_name'] = get_doctor_unit_by_id($admissionQry->doctor_unit_id)->unit_name;
                                    $data['ward_id'] = $admissionQry->sub_ward_id;
                                    $data['ward_name'] = get_sub_ward_by_id($admissionQry->sub_ward_id)->name;
                                    $data['bed_id'] = $admissionQry->bed_id;
                                    $data['bed_name'] = $admissionQry->bed_name;
                                    $data['admission_type'] = $admissionQry->patient_type;
                                    $data['chief_complain_id_or_provisnal_diagnostic_id'] = $admissionQry->provisional_diagnosis;
                                    $data['chief_complain_id_or_provisnal_diagnostic_name'] = get_ipd_provisional_diagnoses_row_by_id($admissionQry->provisional_diagnosis)->name;
                                    $data['remkars'] = ucfirst(@$post_data['remarks']);
                                    $data['guardian_for_id'] = $patientQry->guardian_of;
                                    $data['guardian_for_name'] = $patientQry->guardian_of;
                                    $data['guardian_name'] = $patientQry->guardian_name;
                                    $data['blood_group_id'] = $patientQry->blood_group_id;
                                    $data['blood_group_name'] = get_blood_group_id($patientQry->blood_group_id)->name;
                                    $data['religion_id'] = $patientQry->religion_id;
                                    $data['religion_name'] = get_religions_by_id($patientQry->religion_id)->name;
                                    $data['address'] = $patientQry->local_address;
                                    $data['country_id'] = $patientQry->country_id;
                                    $data['country_name'] = get_country_by_id($patientQry->country_id)->name;
                                    $data['state_id'] = $patientQry->state_id;
                                    $data['state_name'] = get_state_by_id($patientQry->state_id)->name;
                                    $data['city_id'] = $patientQry->city_id;
                                    $data['city_name'] = get_city_by_id(@$patientQry->city_id)->name;
                                    $data['area_id'] = $patientQry->area;
                                    $data['area_name'] = get_area_with_pin_code_by_id($patientQry->area)->area_name;
                                    $data['pin_code'] = $patientQry->pin_code;
                                    $data['pan_no'] = $patientQry->pan_no;
                                    $data['id_type_id'] = $patientQry->id_type;
                                    $data['id_type_name'] = get_id_type_by_id($patientQry->id_type)->name;
                                    $data['id_type_no'] = $patientQry->id_number;
                                    $data['billing_head_id'] = $ipd_service_cart->billing_head_id;
                                    $data['billing_head_name'] = get_billing_head($ipd_service_cart->billing_head_id)->name;
                                    $data['service_head_id'] = $ipd_service_cart->service_head_id;
                                    $data['service_head_name'] = get_service_head($ipd_service_cart->service_head_id)->name;
                                    $data['service_master_code'] = get_service_master($ipd_service_cart->service_master_id)->sm_code;
                                    $data['service_master_name'] = get_service_master($ipd_service_cart->service_master_id)->service_name;
                                    $data['ward_master_id'] = $ipd_service_cart->ward_master_id;
                                    $data['ward_master_name'] = get_ward_master_by_id($ipd_service_cart->ward_master_id)->name;
                                    $data['qunatity'] = $ipd_service_cart->qunatity;
                                    $data['discount_percent'] = $cart_service_discount_type_amount;
                                    $data['discount_amount'] = $cart_service_discount_amount;
                                    $data['service_charge'] = $ipd_service_cart->service_charge;
                                    $data['ipd_opd_service_charge'] = $ipd_service_cart->ipd_service_charge;
                                    $data['patient_type'] =$patientQry->patient_type;
                                    $this->hospital_controller->store_data_in_hospital_service_transactions($data);
                                    ##########  if patient type is internal then make transaction
                                    if($patientQry->patient_type=='internal')
                                    {
                                        ########## share distribution for doctor & referral member  ##########
                                        ##########  variable for doctor & referral share distribution
                                        $doctor_code = $ipd_service_cart->doctor_code;
                                        $order_mode = 'IPD';
                                        $order_type = 'IPD Service Comission';
                                        $transacton_type = 'credit';
                                        ##########  doctor share distribution
                                        $get_doctor_service_master_shares = DB::table('doctor_service_master_shares')->where(['doctor_code'=>$doctor_code,'billing_head_id'=>$ipd_service_cart->billing_head_id,'service_head_id'=>$ipd_service_cart->service_head_id,'service_master_id'=>$ipd_service_cart->service_master_id])->first();
                                        if(@$get_doctor_service_master_shares->discount_type==null)
                                        {
                                            $doctor_commission = 0;
                                        }
                                        else
                                        {
                                            if(@$get_doctor_service_master_shares->discount_type=='percent')
                                            {
                                                $doctor_commission = (@$ipd_service_cart->ipd_service_charge * @$get_doctor_service_master_shares->discount_amt)/100;
                                            }
                                            if(@$get_doctor_service_master_shares->discount_type=='fixed')
                                            {
                                                $doctor_commission = @$ipd_service_cart->ipd_service_charge - @$get_doctor_service_master_shares->discount_amt;
                                            }
                                        }
                                        $doctor_credit = $doctor_commission;
                                        $doctor_debit = 0;
                                        $doctor_remarks = 'Add Balance in doctor account';
                                        HospitalController::store_doctor_transaction($doctor_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$doctor_credit,$doctor_debit,$doctor_remarks);
                                        ##########  referal share distribution
                                        if($post_data['referred_by_master_id']!=null)
                                        {
                                            $referral_code = @get_referral_by_masters($post_data['referred_by_master_id'])->member_code ;
                                            $get_referral_service_master_shares = DB::table('referral_service_master_shares')->where(['referral_member_code'=>$referral_code,'billing_head_id'=>$ipd_service_cart->billing_head_id,'service_head_id'=>$ipd_service_cart->service_head_id,'service_master_id'=>$ipd_service_cart->service_master_id])->first();
                                            if(@$get_referral_service_master_shares->discount_type==null)
                                            {
                                                $referral_commission = 0;
                                            }
                                            else
                                            {
                                                if(@$get_referral_service_master_shares->discount_type=='percent')
                                                {
                                                    $referral_commission = ($ipd_service_cart->ipd_service_charge * @$get_referral_service_master_shares->discount_amt)/100;
                                                }
                                                if(@$get_referral_service_master_shares->discount_type=='fixed')
                                                {
                                                    $referral_commission = $ipd_service_cart->ipd_service_charge - @$get_referral_service_master_shares->discount_amt;
                                                }
                                            }
                                            $referral_credit = $referral_commission;
                                            $referral_debit = 0;
                                            $referral_remarks = 'Add Balance in referral account';
                                            HospitalController::store_referral_transaction($referral_code, $cart_order_id, $order_mode, $order_type, $transacton_type,$referral_credit,$referral_debit,$referral_remarks);
                                        }
                                        ##########   get ipd consulation from hospital controller
                                        $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                                        $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                                        ##########  insert data in ipd transaction table
                                        $balance_amt = $ipd_wallet_balance + $ipd_service_cart->ipd_service_charge;
                                        $receipt_no = $recpt_no;
                                        
                                        $transaction_type = 'Debit';
                                        $reason = 'IPD Service Charge';
                                        $credit_amount = 0;
                                        $debit_amount = $ipd_service_cart->ipd_service_charge;
                                        $balance_amt = $balance_amt;
                                        $remarks = 'IPD Service Charge.';
                                        $payment_mode = 'Cash';
                                        $bank_id = '';
                                        $cheque_date = '';
                                        $check_number = '';
                                        $online_payment_type_id = '';
                                        $online_card_number = '';
                                        $online_bank_id = '';
                                        $online_reference_no = '';
                                        $status = 1;
                                        HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status,$billNo);
                                        ########## update ipd wallet balance
                                        $up_ipd['ipd_wallet_balance'] = $balance_amt;
                                        HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                                    }   
                                    ##########  if patient is external make discount 100 percent
                                    if($patientQry->patient_type=='external')
                                    {
                                        ##########  insert data in all link module department for external patient
                                        if($link_module_status==1)
                                        {
                                            //  if link $link_module_id == 1 insert data in lab reporting.
                                            if($link_module_id==1)
                                            {
                                                $labData['recpt_no'] = $recpt_no;
                                                $labData['request_id'] = $request_id;
                                                $labData['service_type'] = 'IPD';
                                                $labData['uhid'] = $ipd_service_cart->uhid;
                                                $labData['ipid_opid'] = $ipd_service_cart->ipid;
                                                $labData['patient_name'] = $patientQry->first_name.' '.$patientQry->middle_name.' '.$patientQry->last_name;
                                                $labData['patient_age'] = $patientQry->age;
                                                $labData['patient_gender'] = $patientQry->gender_id;
                                                $labData['doctor_code'] = $ipd_service_cart->doctor_code;
                                                $labData['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                                                $labData['department_id'] = $admissionQry->department_id;
                                                $labData['department_name'] = $admissionQry->department_name;
                                                $labData['unit_id'] = $admissionQry->doctor_unit_id;
                                                $labData['unit_name'] = get_doctor_unit_by_id($admissionQry->doctor_unit_id)->unit_name;
                                                $labData['company_id'] = $admissionQry->company_id;
                                                $labData['company_name'] = $admissionQry->company_name;
                                                $labData['ward_id'] = $admissionQry->sub_ward_id;
                                                $labData['ward_name'] = get_sub_ward_by_id($admissionQry->sub_ward_id)->name;
                                                $labData['bed_id'] = $admissionQry->bed_id;
                                                $labData['bed_name'] = $admissionQry->bed_name;
                                                $labData['patient_type'] = $patientQry->patient_type;
                                                ##########  data for disgnostic reporting table
                                                $labData['cart_order_id'] = $cart_order_id;
                                                $labData['service_head_id'] = $ipd_service_cart->service_head_id;
                                                $labData['service_id'] = get_service_master($ipd_service_cart->service_master_id)->sm_code;
                                                $labData['service_name'] = get_service_master($ipd_service_cart->service_master_id)->service_name;
                                                
                                                HospitalController::storeLabDataforExternalPatient($labData);
                                            }
                                            //  if link $link_module_id == 2 insert data in diagnostic reporting.
                                            if($link_module_id==2)
                                            {
                                                ########## data for diagnostic reporting table
                                                $disanostic_data['request_id'] = $request_id;
                                                $disanostic_data['service_type'] = 'IPD';
                                                $disanostic_data['uhid'] = $ipd_service_cart->uhid;
                                                $disanostic_data['ipid_opid'] = $ipd_service_cart->ipid;
                                                $disanostic_data['patient_name'] = $patientQry->first_name.' '.$patientQry->middle_name.' '.$patientQry->last_name;
                                                $disanostic_data['doctor_code'] = $ipd_service_cart->doctor_code;
                                                $disanostic_data['doctor_name'] = $doctoryQry->fist_name.' '.$doctoryQry->middle.' '.$doctoryQry->last_name;
                                                $disanostic_data['department_id'] = $admissionQry->department_id;
                                                $disanostic_data['department_name'] = $admissionQry->department_name;
                                                $disanostic_data['company_id'] = $admissionQry->company_id;
                                                $disanostic_data['company_name'] = $admissionQry->company_name;
                                                $disanostic_data['ward_id'] = $admissionQry->sub_ward_id;
                                                $disanostic_data['ward_name'] = get_sub_ward_by_id($admissionQry->sub_ward_id)->name;
                                                $disanostic_data['bed_id'] = $admissionQry->bed_id;
                                                $disanostic_data['bed_name'] = $admissionQry->bed_name;
                                                $disanostic_data['patient_type'] = $patientQry->patient_type;
                                                ##########  data for disgnostic reporting table

                                                $disanostic_data['cart_request_id'] = $cart_request_id;
                                                $disanostic_data['service_head_id'] = $ipd_service_cart->service_head_id;
                                                $disanostic_data['service_id'] = get_service_master($ipd_service_cart->service_master_id)->sm_code;
                                                $disanostic_data['service_name'] = get_service_master($ipd_service_cart->service_master_id)->service_name;
                                                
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
                                        $insToken->token_for_receipt_no = $request_module_one;
                                        $insToken->cart_order_id = $cart_order_id;
                                        $insToken->uhid = $ipd_service_cart->uhid;
                                        $insToken->ipid_opid = $ipd_service_cart->ipid;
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
                                }
                                
                                ##########  insert data in ipd services table
                                // make qr code for opd service
                                $qr_code_name = time().mt_rand(00,99);
                                $qrcode=$qr_code_name.'.png';
                                $path= website_setting()->assets.'/qr_code/ipd_services/'.$qr_code_name.'.png';
                                QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();

                                $db_serv = new IPD_service;
                                $db_serv->receipt_no = $receipt_module_one;
                                $db_serv->request_id = $request_module_one;
                                $db_serv->qr_code = $qrcode;
                                $db_serv->uhid = $post_data['ipd_cart_uhid'];
                                $db_serv->ipid = $post_data['ipd_cart_ipid'];
                                $db_serv->discount_percent = $service_discount_type_amount;
                                $db_serv->discount_amount = $service_discount_amount;
                                $db_serv->total_amt = $total_amt;
                                $db_serv->remarks = '';
                                $db_serv->user_id = Auth()->User()->id;
                                $db_serv->user_name = Auth()->User()->name;
                                $db_serv->service_status = 2;
                                $db_serv->timestamp = time();
                                $db_serv->save();
                                ########## store ipd service data in request sample collection
                                if($link_module_status==1)
                                {
                                    HospitalController::store_request_sample_collections($receipt_module_one, $request_module_one, $link_module_id, $link_module_name, $uhid, $ipid, $service_type, $patientQry->patient_type);
                                }
                                ########## remove ipd servce session cart
                                IPD_service_session_cart::where(['session_id'=>$ipd_service_session_id,'uhid'=>$post_data['ipd_cart_uhid'],'ipid'=>$post_data['ipd_cart_ipid'],'company_id'=>$post_data['ipd_company_id']])->delete();
                                $request->session()->forget('ipd_service_session_id');
                                $ipid = str_replace('/','_',$ipid);
                                $req_no = str_replace('/','_',$request_module_one);
                                $other_url = "$ipid/ipd-services-receipt/$req_no";
                                return $response = [
                                    'status' => 200,
                                    'msg'=> 'IPD Service added successfully',
                                    'other_url' => $other_url,
                                ];
                            }
                            else
                            {
                                return $response = [
                                    'status' => 206,
                                    'msg'=> 'Item Not Selected Yet.'
                                ];
                            }
                        }
                    }
                    else
                    {
                        return $response = [
                            'status' => 205,
                            'msg'=> 'Please Check This Patient TPA Tracker Estimated Bill Amount: '.$tpa_tracker->estimate_amount,
                            'other_url' =>'',
                        ];
                    }
                }
                else
                {
                    return $response = [
                        'status' => 204,
                        'msg'=> 'Please Create TPA Tracker for This Patient: '.$admissionQry->ip_id,
                        'other_url' =>'',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                // return redirect()->back()->with([$transaction_qry['type']=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
                return redirect()->back()->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with(['error'=>$transaction_qry['msg']]);
            }
        }
    }
    function cancel_ipd_cart_service_by_order_id(Request $request)
    {
        if($post_data = $request->all())
        {
            $service_cart_order_id = $post_data['order_id'];
            ########## check ipd cart order id is valid or not
            $ipd_serivce_cart = $this->get_ipd_service_cart_row_by_order_id($service_cart_order_id);
            if($ipd_serivce_cart==true)
            {
                $ipid = $ipd_serivce_cart->ipid;
                $uhid = $ipd_serivce_cart->uhid;
                ##########  if cart order id is valid then update ipd service
                IPD_service::where(['receipt_no'=>$ipd_serivce_cart->receipt_no])->update(['cancellation_status'=>1,'cancellation_date'=>time()]);
                ##########  if cart order id is valid then update ipd service cart data
                $cancellation_order_id = 'C'.date('Y').time().mt_rand(00,99);
                $up['status'] = 6;
                $up['cancellation_receipt_no'] = 'C'.date('Y').time();
                $up['cancellation_order_id'] = $cancellation_order_id;
                $up['cancellation_remarks'] = 'Cancelled Service';
                $up['cancellation_date'] = time();
                $up['cancellation_by_user_id'] = Auth()->User()->id;
                $up['cancellation_by_user_name'] = Auth()->User()->name;
                IPD_service_cart::where(['order_id'=>$service_cart_order_id])->update($up);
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
                ##########   get ipd consulation from hospital controller
                $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                $billNo = $ipd_consultation->appointment_number;
                ##########  insert data in ipd transaction table
                $balance_amt = $ipd_wallet_balance - $ipd_serivce_cart->ipd_service_charge;
                $receipt_no = $cancellation_order_id;
                $transaction_type = 'Debit';
                $reason = 'IPD Service Cancellation';
                $credit_amount = $ipd_serivce_cart->ipd_service_charge;
                $debit_amount = 0;
                $balance_amt = $balance_amt;
                $remarks = 'IPD Service Cancellation.';
                $payment_mode = 'Cash';
                $bank_id = '';
                $cheque_date = '';
                $check_number = '';
                $online_payment_type_id = '';
                $online_card_number = '';
                $online_bank_id = '';
                $online_reference_no = '';
                $status = 1;
                HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo);
                ########## update ipd wallet balance
                $up_ipd['ipd_wallet_balance'] = $balance_amt;
                HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                $response = [
                    'status'=>200,
                    'msg'=>'Service Cancelled successfully.'
                   
                ];
            }
            else
            {
                $response = [
                    'status'=>201,
                    'msg'=>'Invalid Order ID.'
                   
                ];
            }
            return json_encode($response);
        }
    }
    function ipd_tpa_packages(Request $request)
    {
        $data = $request->all();
        $results = MediclaimSurgicalPackage::where(['tpa_id'=>$data['companyId'],'ward_master_id'=>$data['ward_master_id'],'status'=>1])->where("package_name","like","%".$request->service_name."%")->orderBy('package_name','asc')->get();
        // $results = DB::table('users')->where(['status'=>1])->where("name","like","%".$request->username."%")->orderBy('name','asc')->get();
        // IPD_Consultation::where("ip_id","like","%".$post_data['request_id']."%")->where('status',1)->limit(10)->get();
        // $output = '<option value="">~~ Select One ~~</option>';
        // foreach($results as $result)
        // {   
        //     $output .= '<option value="'.$result->id.'" data-packagePrice="'.$result->package_price.'" data-packageName="'.$result->package_name.'">'.$result->package_name.'</option>';
        // }
        // echo $output;
        ################################################################################################################################
        // $output .= '
        // <ul style="list-style-type: none;">';
        // foreach($results as $result)
        // {
        // $output .= '
        //         <li>
        //             <a href="javascript:void(0)" id="surgical_package_id" class="surgical_package_id" 
        //             data-surgical_package_id="'.$result->id.'" 
        //             data-packageName="'.$result->package_name.'"
        //             data-packagePrice="'.$result->package_price.'"
        //         > '.$result->package_name.'</a>
        //         </li>';
        // }
        // $output .= '</ul>';
        // echo $output;
        ################################################################################################################################
        $output .= '
        <div style="height:300px; overflow: scroll; top: 0;">';
        foreach($results as $result)
        {
        $output .= '
                <div class="search_suggestion" style="margin:10px;">
                    <a href="javascript:void(0)" id="surgical_package_id" class="surgical_package_id" 
                    data-surgical_package_id="'.$result->id.'" 
                    data-packageName="'.$result->package_name.'"
                    data-packagePrice="'.$result->package_price.'"
                > '.$result->package_name.'</a>
                </div>';
        }
        $output .= '</div>';
        echo $output;

    }
    function add_package_in_session_cart(Request $request)
    {
        $post_data = $request->all();
        if($request->session()->get('package_session_id'))
        {
            $package_session_id = $request->session()->get('package_session_id');
        }
        else
        {
            $package_session_id = $request->session()->put('package_session_id', mt_rand(00000000,99999999));
            $package_session_id = $request->session()->get('package_session_id');
        }
        $package = Mediclaim_package_detail::Where(['package_id'=>$post_data['package_id']])->first();
        
        ##########  check package already exist in session cart
        $result = Ipd_package_session_cart::where(['package_id'=>@$post_data['package_id'],'session_id'=>$package_session_id])->first();
        if($result)
        {
            echo "Package already Inserted.";
        }
        else
        {
            $db = new Ipd_package_session_cart;
            $db->session_id = $package_session_id;
            $db->uhid = @$post_data['ipd_cart_uhid'];
            $db->ipid = @$post_data['ipd_cart_uhid'];
            $db->applicable_date = @$post_data['applicable_date'];
            $db->end_date = @$post_data['end_date'];
            $db->package_id = @$post_data['package_id'];
            $db->package_name = @$package->package_name;
            $db->hospital_charge = @$package->hospital_charge;
            $db->pharmacy_charge = @$package->pharmacy_charge;
            $db->implants_charge = @$package->implants_charge;
            $db->package_charge = @$package->total_charge;
            $db->discount_p = 0.00;
            $db->discount_r = 0.00;
            $db->net_package = @$package->total_charge;
            $db->save();
            echo "Package added successfully.";
        }
    }
    function remove_row_for_package_session_cart(Request $request)
    {
        $post_data = $request->all();
        Ipd_package_session_cart::where('id',$post_data['request_id'])->delete();
        echo "Package removed successfully";
    }
    function store_ipd_package(Request $request)
    {
        if($post_data = $request->all())
        {
            ##########  get all session cart data as per ipid uhid
            $package_session_id = $request->session()->get('package_session_id');
            $carts = Ipd_package_session_cart::where(['session_id'=>$package_session_id])->get();
            if(count(@$carts)>0)
            {
                $total_amt = 0;
                $billNo = $ipd_const_row->appointment_number;
                $uhid = $post_data['ipd_cart_uhid'];
                $ipid = $post_data['ipd_cart_ipid'];
                $i = 0;
                $link_module_status = 0;
                $link_module_id='';
                $link_module_name='';
                $service_type = 'IPD';
                $receipt_module_one = 'REC'.time().mt_rand(000,999);
                $receipt_module_two = 'REC'.time().mt_rand(000,999);
                $request_module_one = get_today_order_id('REQ/IPD/', 'request_sample_collections');
                $request_module_two = 'REQ'.time().mt_rand(000,999);
                $cart_order_id = time().mt_rand(00,99);
                $recpt_no = 'PACKAGE'.time();
                $ipd_const_row = DB::table('ipd_consultations')->where(['ip_id'=>$post_data['ipd_cart_ipid'],'member_code'=>$post_data['ipd_cart_uhid']])->first();
                if($ipd_const_row)
                {
                    foreach($carts as $cart)
                    {
                        ##########  if cart data exist insert data in Ipd_package table
                        $cart_db = new Ipd_package;
                        $cart_db->receipt_no = @$recpt_no;
                        $cart_db->order_id =  $cart_order_id;
                        $cart_db->uhid = $cart->uhid;
                        $cart_db->ipid = $cart->ipid;
                        $cart_db->comapny_id = $ipd_const_row->company_id;
                        $cart_db->comapny_name = $ipd_const_row->company_name;
                        $cart_db->department_id = $ipd_const_row->department_id;
                        $cart_db->department_name = $ipd_const_row->department_name;
                        $cart_db->ward_id = $ipd_const_row->sub_ward_id;
                        $cart_db->ward_name = get_sub_ward_by_id($ipd_const_row->sub_ward_id)->name;
                        $cart_db->applicable_date = $cart->applicable_date;
                        $cart_db->end_date = $cart->end_date;
                        $cart_db->package_id = $cart->package_id;
                        $cart_db->package_name = $cart->package_name;
                        $cart_db->hospital_charge = $cart->hospital_charge;
                        $cart_db->pharmacy_charge = $cart->pharmacy_charge;
                        $cart_db->implants_charge = $cart->implants_charge;
                        $cart_db->package_charge = $cart->package_charge;
                        $cart_db->discount_p = $cart->discount_p;
                        $cart_db->discount_r = $cart->discount_r;
                        $cart_db->net_package = $cart->net_package;
                        $cart_db->created_by_id = Auth()->User()->id;
                        $cart_db->created_by_name = Auth()->User()->name;
                        $cart_db->center_code = Auth()->User()->center_code;
                        $cart_db->time_stamps = time();
                        $cart_db->save();
                        ##########  get package services 
                        $package_services = Mediclaim_service_package_master::Where(['package_id'=>$cart->package_id])->get();
                        foreach($package_services as $package_service)
                        {
                            $link_module_id = get_service_head($package_service->service_head_id)->link_services;
                            $link_module_name = @get_link_modules_by_id($link_module_id)->name;
                            $cart_order_id = time().$i++;
                            if($link_module_id !='' && $link_module_name!='')
                            {
                                $link_module_status = 1;
                                $recpt_no = $receipt_module_one;
                                $request_id = $request_module_one;
                            }
                            ########## insert data in Ipd_package_cart table
                            $package_cart_db = new Ipd_package_cart;
                            $package_cart_db->receipt_no = $recpt_no;
                            $package_cart_db->ipd_package_order_id = $cart_order_id;
                            $package_cart_db->request_id = @$request_module_one;
                            $package_cart_db->link_module_id = @$link_module_id;
                            $package_cart_db->link_module_name = @$link_module_name;
                            $package_cart_db->order_id = time().$i++;
                            $package_cart_db->uhid = $cart->uhid;
                            $package_cart_db->ipid = $cart->uhid;
                            $package_cart_db->comapny_id = @$ipd_const_row->comapny_id;
                            $package_cart_db->comapny_name = @$ipd_const_row->comapny_name;
                            $package_cart_db->department_id = @$ipd_const_row->department_id;
                            $package_cart_db->department_name = @$ipd_const_row->department_name;
                            $package_cart_db->ward_id = $ipd_const_row->sub_ward_id;
                            $package_cart_db->ward_name = get_sub_ward_by_id($ipd_const_row->sub_ward_id)->name;
                            $package_cart_db->applicable_date = $cart->applicable_date;
                            $package_cart_db->end_date = $cart->end_date;
                            $package_cart_db->package_id = $cart->package_id;
                            $package_cart_db->package_name = $cart->package_name;
                            $package_cart_db->service_head_id = $package_service->service_head_id;
                            $package_cart_db->service_head_name = $package_service->service_head_name;
                            $package_cart_db->service_master_code = $package_service->service_master_code;
                            $package_cart_db->service_master_name = $package_service->service_master_name;
                            $package_cart_db->quantity = $package_service->quantity;
                            $package_cart_db->created_by_id = Auth()->User()->id;
                            $package_cart_db->created_by_name = Auth()->User()->name;
                            $package_cart_db->center_code = Auth()->User()->center_code;
                            $package_cart_db->time_stamps = time();
                            $package_cart_db->save();
                            
                        }
                        ########## store ipd service data in request sample collection
                        if($link_module_status==1)
                        {
                            HospitalController::store_request_sample_collections($receipt_module_one, $request_module_one, $link_module_id, $link_module_name, $uhid, $ipid, $service_type);
                            ########## update ipd package row
                            Ipd_package::where('id',$cart_db->id)->update(['request_id'=>@$request_module_one]);
                        }
                        ##########   get ipd consulation from hospital controller
                        $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                        $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                        ##########  insert data in ipd transaction table
                        $balance_amt = $ipd_wallet_balance + $cart->net_package;
                        $receipt_no = $recpt_no;
                        $transaction_type = 'Debit';
                        $reason = 'IPD Package Charge';
                        $credit_amount = 0;
                        $debit_amount = $cart->net_package;
                        $balance_amt = $balance_amt;
                        $remarks = 'IPD Package Charge.';
                        $payment_mode = 'Cash';
                        $bank_id = '';
                        $cheque_date = '';
                        $check_number = '';
                        $online_payment_type_id = '';
                        $online_card_number = '';
                        $online_bank_id = '';
                        $online_reference_no = '';
                        $status = 1;
                        HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo);
                        ########## update ipd wallet balance
                        $up_ipd['ipd_wallet_balance'] = $balance_amt;
                        HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                    }
                    ########## remove ipd package session cart
                    Ipd_package_session_cart::where(['session_id'=>$package_session_id])->delete();
                    $request->session()->forget('package_session_id');
                    return redirect()->back()->with('success','IPD Package added successfully.');
                }
                else
                {
                    return redirect()->back()->with('error',"Invalid IPID & UHID.");
                }
                
            }
            else
            {
                return redirect()->back()->with('error',"No Package added in cart.");
            }
        }
    }
    function ipd_delete_all_session_surgical_packages(Request $request)
    {
        $package_session_id = $request->session()->get('surgical_package_session_id');
        IpdTpaPacakageSessionCart::where(['session_code'=>$package_session_id])->delete();
    }
    function store_tpa_surgical_ipd_package(Request $request)
    {
        $post_data = $request->all();
        if($request->session()->get('surgical_package_session_id'))
        {
            $package_session_id = $request->session()->get('surgical_package_session_id');
        }
        else
        {
            $package_session_id = $request->session()->put('surgical_package_session_id', mt_rand(00000000,99999999));
            $package_session_id = $request->session()->get('surgical_package_session_id');
        }
        $package = Mediclaim_package_detail::Where(['package_id'=>$post_data['package_id']])->first();
        ##########  check package already exist in session cart
        $ipdConslt = true;//get_ipd_consultations_selected_row_by_ipid($post_data['ipd_cart_ipid']);
        if($ipdConslt==true)
        {
            $package = get_mediclaim_surgical_package_row_by_id($post_data['surgical_package_id']);
            $result = IpdTpaPacakageSessionCart::where(['package_id'=>@$post_data['surgical_package_id'],'session_code'=>$package_session_id])->first();
            if($result)
            {
                echo "Package already Inserted.";
            }
            else
            {
                if($package==true)
                {
                    $db = new IpdTpaPacakageSessionCart;
                    $db->session_code = $package_session_id;
                    // $db->uhid = @$post_data['ipd_cart_uhid'];
                    // $db->ipid = @$post_data['ipd_cart_uhid'];
                    $db->applicable_date = @$post_data['package_applicable_date'];
                    $db->end_date = @$post_data['package_end_date'];
                    $db->package_id = $package->id;
                    $db->package_name = $package->package_name;
                    $db->package_price = $package->package_price;
                    $db->save();
                    echo "Package added successfully.";
                }
                else
                {
                    echo "Invalid Package.";
                }
            }
        }
        else
        {
            echo "Invalid Patient.";
        }
    }
    function delete_ipd_surgical_session_cart_item_row(Request $request)
    {
        $data = $request->all();
        IpdTpaPacakageSessionCart::where(['id'=>$data['request_id']])->delete();
        return "Item Removed Successfully";
    }
    function store_ipd_tpa_billing_head_packages(Request $request)
    {
        $post_data = $request->post();
        $billNo = time().mt_rand(00,99);
        $i=0;
        $totalAmount = 0;
        $recNo = time().mt_rand(00,99);
        $ipdConslt = get_ipd_consultations_selected_row_by_ipid($post_data['ipd_cart_ipid']);
        $package_session_id = $request->session()->get('surgical_package_session_id');
        $carts = IpdTpaPacakageSessionCart::where(['session_code'=>$package_session_id])->get();
        // get ipd patient company details
        $company_query = get_company_by_id($ipdConslt->company_id);
        // get ipd mediclaim tpa tracker details
        $tpa_where_case['ipid'] = $ipdConslt->ip_id;
        $tpa_where_case['cancel_status'] = 0;
        $tpa_column = array('ipid','estimate_amount','approved_amount','created_at');
        $tpa_tracker = get_row_with_where_condition_with_selected_column('mediclaim_tpa_trackers',$tpa_where_case,$tpa_column);
        if($ipdConslt==true)
        {
            // check company mediclaim status with tpa tracker status
            if(($company_query->mediclaim_status=='true' && $tpa_tracker==true) || $company_query->mediclaim_status=='false')
            // if(true)
            {
                $total_ipd_package_carts = $carts->toArray();
                $total_ipd_package_cart_amount = array_sum(array_column($total_ipd_package_carts, 'package_price'));
                $current_ipd_bill_details = $this->hospital_controller::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipdConslt->ip_id,$ipdConslt->member_code);
                $total_ipd_bill_amount = $current_ipd_bill_details['totalHospitalServiceCharge'] + $current_ipd_bill_details['totalPharmacyCharge'] + $current_ipd_bill_details['totalPackageCharge'];
                // check tpa tracker status with estimate amount
                if(($tpa_tracker==true && $tpa_tracker->estimate_amount > ($total_ipd_bill_amount + $total_ipd_package_cart_amount)) || $tpa_tracker==false)
                // if(true)
                {
                    if(count($carts)>0)
                    {
                        $packageCreated_at = '';
                        foreach($carts as $cart)
                        {
                            $packageCreated_at = date("Y-m-d ".date("H:i:s",time()), strtotime($cart->applicable_date));
                            $totalAmount += $cart->package_price;
                        }
                        $insDbI = new IpdTpaPackage;
                        $insDbI->bill_no = $billNo;
                        $insDbI->receipt_no = $recNo;
                        $insDbI->uhid = $ipdConslt->member_code;
                        $insDbI->ipid = $ipdConslt->ip_id;
                        $insDbI->total_amount = $totalAmount;
                        $insDbI->center_code = Auth()->User()->center_code;
                        $insDbI->created_by_id = Auth()->User()->id;
                        $insDbI->created_by_name = Auth()->User()->name;
                        $insDbI->time_stamp = time();
                        $insDbI->tpa_id = $ipdConslt->company_id;
                        $insDbI->tpa_name = get_company_by_id($ipdConslt->company_id)->credit_compay;
                        $insDbI->department_id  = $ipdConslt->department_id;
                        $insDbI->department_name  = get_hospital_sub_department_by_id($ipdConslt->department_id)->name;
                        $insDbI->created_at = $packageCreated_at;
                        $insDbI->save();
                        foreach($carts as $cart)
                        {
                            $i++;
                            $package = get_mediclaim_surgical_package_row_by_id($cart->package_id);
                            $packageCart = IpdTpaPacakageCart::where(['ipid'=>$ipdConslt->ip_id,'mediclaim_surgical_package_code'=>$package->code])->first();
                            if(true)
                            {
                                $insDb = new IpdTpaPacakageCart;
                                $insDb->ipd_tpa_package_id = $insDbI->id;
                                $insDb->bill_no = $billNo;
                                $insDb->order_id = time().$i;
                                $insDb->uhid = $ipdConslt->member_code;
                                $insDb->ipid = $ipdConslt->ip_id;
                                $insDb->applicable_date = $cart->applicable_date;
                                $insDb->end_date = $cart->applicable_date;
                                $insDb->package_price = $package->package_price;
                                $insDb->center_code = Auth()->User()->center_code;
                                $insDb->created_by_id = Auth()->User()->id;
                                $insDb->created_by_name = Auth()->User()->name;
                                $insDb->time_stamp = time();
                                $insDb->tpa_id = $ipdConslt->company_id;
                                $insDb->tpa_name = get_company_by_id($ipdConslt->company_id)->credit_compay;
                                $insDb->department_id  = $ipdConslt->department_id;
                                $insDb->department_name  = get_hospital_sub_department_by_id($ipdConslt->department_id)->name;
                                $insDb->billing_head_master_id = $package->billing_head_master_id;
                                $insDb->billing_head_master_name = $package->billing_head_master_name;
                                $insDb->mediclaim_surgical_package_id = $package->id;
                                $insDb->mediclaim_surgical_package_code = $package->code;
                                $insDb->mediclaim_surgical_package_name = $package->package_name;
                                $insDb->created_at = $packageCreated_at;
                                $insDb->save();
                            }
                        }
                        IpdTpaPacakageSessionCart::where(['session_code'=>$package_session_id])->delete();
                        return redirect()->back()->with('success',"Package Added Successfully.");
                        
                    }
                    else
                    {
                        return redirect()->back()->with('error',"Package not Selected Yet.");
                    }
                }
                else
                {
                    return redirect()->back()->with('error',"Please Check This Patient TPA Tracker Estimated Bill Amount: ".$tpa_tracker->estimate_amount);
                }
            }
            else
            {
                return redirect()->back()->with('error',"Please Create TPA Tracker for This Patient: ".$ipdConslt->ip_id);
            }
        }
        else
        {
            return redirect()->back()->with('error',"Invalid Patient.");
        }
    }
    function ipd_package_recript(Request $request,$bill_no, $receipt_no='')
    {
        $page_data = get_current_page_data();
        $page_data['row'] = IpdTpaPackage::with('getPackageCart','getIpdDetails')->where(['bill_no'=>$bill_no])->first();
        return view('ipd/ipd_package_recript',['page_data'=>$page_data,'result'=>$result]);
    }
    function ipd_package_delete(Request $request,$bill_no, $rowId)
    {
        $page_data = get_current_page_data();
        $updata['cancellationId'] = get_today_order_id('CAN/PACK/','ipd_tpa_packages');
        $updata['cancelled_by_user_id'] = Auth()->User()->id;
        $updata['cancelled_by_user_name'] = Auth()->User()->name;
        $updata['cancellation_time'] = time();
        $updata['status'] = 2;
        // IpdTpaPackage::where(['bill_no'=>$bill_no,'receipt_no'=>$receipt_no])->update($updata);
        IpdTpaPacakageCart::where(['bill_no'=>$bill_no,'id'=>$rowId])->update($updata);
        return redirect()->back()->with('success',"Package Cancelled Successfully");
    }
    function ipd_bed_transfer(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = 'ipd/transaction/store-ipd-bed-transfer';
        $results = IPD_Consultation::where('status',1)->orderBy('id','DESC')->paginate(5000);
        return view('ipd/ipd_bed_transfer',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_ipd_admission_result(Request $request)
    {
        $post_data = $request->all();
        $results = IPD_Consultation::select('ip_id')->where("ip_id","like","%".$post_data['request_id']."%")->where('status',1)->limit(10)->get();
        if(count($results)>0)
        {
            $output = '';
            $output .= '<ul style="list-style: none;">';
            foreach($results as $result)
            {
                $output .= '<li style="border: 1px solid #e1d6d6; margin: 1px 1px 1px -32px;"><a href="javascript:void(0)" class="get_ipd_admission_data_by_ipid" data-ipid="'.$result->ip_id.'">'.$result->ip_id.'</a></li>';
            }
            $output .= '</ul>';
            $response = [
                'status'=>200,
                'output' => $output,
            ];
        }
        else
        {
            $response = [
                'status'=>201,
                'output' => '',
            ];
        }
        
        // echo $output;
        return json_encode($response);
    }
    function get_ipd_admission_row_by_ipid(Request $request)
    {
        $post_data = $request->all();
        $result = IPD_Consultation::where("ip_id",$post_data['ipid'])->first();
        $doctor_name = get_member_by_code($result->doctor_id)->first_name.' '.get_member_by_code($result->doctor_id)->middle_name.' '.get_member_by_code($result->doctor_id)->last_name;
        $ward_name = get_sub_ward_by_id($result->sub_ward_id)->name;
        if($result)
        {
            $response = [
                'status'=>200,
                'output' => $result,
                'doctor_name' => $doctor_name,
                'ward_name' => $ward_name,
            ];
        }
        else
        {
            $response = [
                'status'=>201,
                'output' => '',
            ];
        }
        return json_encode($response);
    }
    function store_ipd_bed_transfer(Request $request)
    {
        if($post_data = $request->post())
        {
            $ipid = $post_data['ipid'];
            $uhid = $post_data['uhid'];
            ##########  get ipd consultation by ipid and uhid
            $ipd_consultation = $this->get_ipd_consultation_row_by_ipid_uhid($ipid,$uhid);
            if($ipd_consultation==true)
            {
                $validated = $request->validate([
                    'uhid' => 'required',
                    'ipid' => 'required',
                    'sub_ward_id' => 'required',
                    'bed_id' => 'required',
                ]);
                ##########  update ipd consultation table
                $update_data['sub_ward_id'] = $post_data['sub_ward_id'];
                $update_data['bed_id'] = $post_data['bed_id'];
                $update_data['bed_name'] = get_bed_by_id($post_data['bed_id'])->bed_number;
                $this->update_ipd_consultation($ipid, $uhid, $update_data);
                ########## after update ipd consultation update bed master
                $bed_id = $post_data['bed_id'];
                $update_bed['status'] = 0;
                $this->update_bed_master($bed_id, $update_bed);
                $bed_id = $ipd_consultation->bed_id;
                $update_bed['status'] = 1;
                $this->update_bed_master($bed_id, $update_bed);
                ##########  after update ipd consultation & bed master insert data in ipd bed transfer table
                $insdb = new IPD_bed_transfer;
                $insdb->receipt_no = get_today_order_id('BED/TRANS', 'ipd_bed_transfers');
                $insdb->uhid = $uhid;
                $insdb->ipid = $ipid;
                $insdb->qr_code = '';
                $insdb->patient_name = $ipd_consultation->patient_full_name;
                $insdb->admission_date = $ipd_consultation->created_at;
                $insdb->from_ward_id = $ipd_consultation->sub_ward_id;
                $insdb->from_ward_name = get_sub_ward_by_id($ipd_consultation->sub_ward_id)->name;
                $insdb->from_bed_id = $ipd_consultation->bed_id;
                $insdb->from_bed_name = $ipd_consultation->bed_name;
                $insdb->to_ward_id = $post_data['sub_ward_id'];
                $insdb->to_ward_name = get_sub_ward_by_id($post_data['sub_ward_id'])->name;
                $insdb->to_bed_id = $post_data['bed_id'];
                $insdb->to_bed_name = get_bed_by_id($post_data['bed_id'])->bed_number;
                $insdb->transfer_date = time();
                $insdb->remark = $post_data['remarks'];
                $insdb->center_code = Auth()->User()->center_code;
                $insdb->created_by_id = Auth()->User()->id;
                $insdb->created_by_name = Auth()->User()->name;
                $insdb->timestamp = time();
                $insdb->save();
                return redirect()->back()->with('success',"Patient Bed Update successfully.");
            }
            else
            {
                return redirect()->back()->with('error',"Invalid Patient for bed transerfer.");
            }
        }
    }
    function ipd_discharge_bill(Request $request)
    {
        $page_data = get_current_page_data();
        $results = MasterIPDController::get_admitted_patient_by_user_type();
        return view('ipd/ipd_discharge_bill',['results'=>$results,'page_data'=>$page_data]);
    }
    function get_ipd_service_cart_list(Request $request)
    {
        if($data = $request->all())
        {
            $output = '
            <div class="form-group row">
                <div class="col-lg-4 col-md-4">
                    <a href="javascript:void();" class="btn btn-info m-r-20 hospital_discount_btn">Hospital</a>
                    <a href="javascript:void();" class="btn btn-info m-r-20 pharmacy_discount_btn">Pharmacy</a>
                    <a href="javascript:void();" class="btn btn-info m-r-20 package_discount_btn">Package</a>
                </div>
            </div>
            ';
            $ipd_transaction_details = get_ipd_current_ipd_bill_amount_by_ipid_uhid($data['ipid'],$data['uhid']);
            $ipd_conslt = IPD_Consultation::select('ip_id','member_code','appointment_number','ipd_pharmacy_wallet_balance','total_ipd_refund','total_ipd_payment','ipd_discount_amount','ipd_discount_percent')->where(['ip_id'=>$data['ipid'],'member_code'=>$data['uhid']])->first();
            $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$data['uhid'],'ipid'=>$data['ipid']])->where('status','!=','6')->get();
            $ipd_package_cart = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$data['uhid'],'ipid'=>$data['ipid'],'status'=>1])->get();
            $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$data['uhid'],'ipid'=>$data['ipid']])->where('status','!=','6')->get();

            $ipd_transaction_credit = DB::table('ipd_transactions')->where(['uhid'=>$data['uhid'],'ipid'=>$data['ipid'],'transaction_type'=>'Credit','reason'=>'Add Balance'])->sum('credit_amount');
            $total_ipd_service_charge = 0;
            ##########  total service charge calculation
            foreach($ipdServiceCarts as $cart)
            {
                $total_ipd_service_charge += $cart->service_charge;
                $total_discount_amount += $cart->discount_amount;
                $schemeDiscountAmt = $cart->service_charge - $cart->ipd_service_charge;
                $totalSchemeDiscount += $schemeDiscountAmt;
            }
            foreach($ipd_package_cart as $package_cart)
            {
                $total_ipd_package_charge += $package_cart->package_price;
            }
            ##########  ipd ot booking charge calculation
            $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount','status')->where(['uhid'=>$data['uhid'],'ipid_opid'=>$data['ipid'],'status'=>1])->get();
            $totalOtCharge = 0;
            foreach($otChargeCarts as $otChargeCart)
            {
                $totalOtCharge += $otChargeCart->ot_service_charge_amount;
            }
            $totalIpdCharge = $total_ipd_service_charge + $totalOtCharge;
            $discount_amount = ($total_discount_amount>0) ? ($total_discount_amount - $ipd_transaction_credit) : 0;
            $totalRefundAmount = $ipd_conslt->total_ipd_refund;
            $totalPaidAmount = $ipd_transaction_details['totalPaidAmount'];//$ipd_conslt->total_ipd_payment;
            $totalDiscountAmount = $totalSchemeDiscount + $ipd_conslt->ipd_discount_amount;
            $balanceAmount = ($totalIpdCharge + $totalRefundAmount)  - ($totalPaidAmount + $totalDiscountAmount);
            $ipd_services = DB::table('ipd_services')->where(['ipid'=>$data['ipid'],'uhid'=>$data['uhid']])->get();
            if(count($ipd_services)>0)
            
            {
                $output .= '
                <form method="post" action="/ipd/transaction/ipd-service-discount" class="hospital_discount_view" style="display:none;">
                    <input type="hidden" name="_token" value="'.csrf_token().'" />
                    <input type="hidden" name="service_type" value="IPD"> 
                    <input type="hidden" name="service_name" value="service">
                    <table class="table table-striped table-hover full-width"
                    id="example4">
                    <thead>
                        <tr class="theade_tr_style">
                            <th> Bill No	 </th>
                            <th> UHID </th>
                            <th> IPID	 </th>
                            <th> Paid Amount</th>
                            <th> Total Charge</th>
                            <th> Discount Percent</th>
                            <th> Discount Amount</th>
                            <th> Balance Amount</th>
                        </tr>
                    </thead>
                    <tbody>';

                        $output .= '
                            <input type="hidden" name="opd_service_receipt_no[]" value="'.$ipd_service->receipt_no.'">
                            <input type="hidden" name="ipid" value="'.$data['ipid'].'">
                            <input type="hidden" name="uhid" value="'.$data['uhid'].'">
                        ';
                        $output .= '
                            <tr class="odd gradeX">
                                <td>'.$ipd_conslt->appointment_number.'</td>
                                <td>'.$ipd_conslt->member_code.'</td>
                                <td>'.$ipd_conslt->ip_id.'</td>
                                <td>'.round($totalPaidAmount).'.00</td>
                                <td>'.round($totalIpdCharge).'.00</td>
                                <td>'.$ipd_conslt->ipd_discount_percent.'%</td>
                                <td>'.round($ipd_conslt->ipd_discount_amount).'.00</td>
                                <td>'.round($balanceAmount).'.00</td>
                            </tr>';
                        $i++;
                        $output .= '
                        </tbody>
                    </table>
                    <br><br>
                    <div class="card card-box">
                        <div class="card-body" id="bar-parent10">     
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Total Amount</label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" id="opd_total_amount"  name="opd_total_amount" placeholder="Total Service Charge" value="'.round($totalIpdCharge).'" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Scheme Discount</label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" id="scheme_amount"  name="scheme_amount"  value="'.round($totalSchemeDiscount).'" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Discountable Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" placeholder="Discountable Amount" value="'.round($totalIpdCharge).'" readonly>
                                    <input type="hidden"  id="opd_discountable_amt" name="opd_discountable_amt" placeholder="Discountable Amount" value="'.round($totalIpdCharge - $totalSchemeDiscount).'" readonly>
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
            }
            $output .= '
                <form method="post" action="/ipd/transaction/ipd-medicine-discount" class="pharmacy_discount_view" style="display:none;" autocomplete="off">
                    <input type="hidden" name="_token" value="'.csrf_token().'" />
                    <table class="table table-striped table-hover full-width"
                    id="example4">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap> Pharmacy	 </th>
                            <th nowrap> Total Charge		 </th>
                            <th nowrap> Scheme Discount		 </th>
                            <th nowrap> Net Amount		 </th>
                            <th nowrap> Discount precentage </th>
                            <th nowrap> Discount Rupees	 </th>
                            <th nowrap> Net Bill Amount     </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> Pharmacy	 </td>
                            <td> 
                                <input type="text" class="form-control" readonly="readonly" value="'.round(@$ipd_transaction_details['totalPharmacyCharge']).'"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" readonly="readonly" value="'.round(@$ipd_transaction_details['totalPharmacyDiscountAmt']).'"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" readonly="readonly" name="total_pharmacy_amt" value="'.round(@$ipd_transaction_details['totalPharmacyCharge'] - $ipd_transaction_details['totalPharmacyDiscountAmt']).'" id="total_pharmacy_amt"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" required name="pharmacy_discount_percent" id="pharmacy_discount_percent"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" required  name="pharmacy_discount_fix" id="pharmacy_discount_fix">	 
                            </td>
                            <td> 
                                <input type="text" required class="form-control" readonly="readonly" name="pharamcy_payable_amount" id="pharamcy_payable_amount">  
                            </td>
                        </tr>
                        </tbody>
                        </tbody>
                    </table>
                    <div class="form-group row">
                        <div class="col-lg-10 col-md-10"></div>
                        <div class="col-lg-2 col-md-2">
                            <input type="hidden" name="uhid" value="'.@$data['uhid'].'"> 
                            <input type="hidden" name="ipid" value="'.@$data['ipid'].'"> 
                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                            <button type="reset" class="btn btn-default">Reset</button>
                        </div>
                    </div> 
                </form>
            ';
            $output .= '
                <form method="post" action="/ipd/transaction/ipd-service-discount" class="package_discount_view" style="display:none;" autocomplete="off">
                    <input type="hidden" name="_token" value="'.csrf_token().'" />
                    <input type="hidden" name="service_type" value="IPD">
                    <input type="hidden" name="service_name" value="package">
                    <table class="table table-striped table-hover full-width"
                    id="example4">
                    <thead>
                        <tr class="theade_tr_style">
                            <th nowrap> Package	 </th>
                            <th nowrap> UHID		 </th>
                            <th nowrap> IPID		 </th>
                            <th nowrap> Package Amount </th>
                            <th nowrap> Discount precentage </th>
                            <th nowrap> Discount Rupees	 </th>
                            <th nowrap> Net Bill Amount     </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td> Package </td>
                            <td> 
                                <input type="text" class="form-control" readonly="readonly" value="'.$data['uhid'].'"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" readonly="readonly" value="'.$data['ipid'].'"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" readonly="readonly" name="total_ipd_package_amt" value="'.round($total_ipd_package_charge).'" id="total_ipd_package_amt"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control ipd_package_discount_percent" required name="ipd_package_discount_percent" id="ipd_package_discount_percent"> 
                            </td>
                            <td> 
                                <input type="text" class="form-control" required  name="ipd_package_discount_fix_amt" id="ipd_package_discount_fix_amt">	 
                            </td>
                            <td> 
                                <input type="text" required class="form-control" readonly="readonly" name="ipd_package_payable_amount" id="ipd_package_payable_amount">  
                            </td>
                        </tr>
                        </tbody>
                        </tbody>
                    </table>
                    <div class="form-group row">
                        <div class="col-lg-10 col-md-10"></div>
                        <div class="col-lg-2 col-md-2">
                            <input type="hidden" name="uhid" value="'.@$data['uhid'].'"> 
                            <input type="hidden" name="ipid" value="'.@$data['ipid'].'"> 
                            <button type="submit" class="btn btn-info m-r-20">Save</button>
                            <button type="reset" class="btn btn-default">Reset</button>
                        </div>
                    </div> 
                </form>
            ';
        }
        $response = [
            'data' => $output,
        ];
        return json_encode($response);
    }
    function old_get_ipd_service_cart_list(Request $request)
    {
        if($data = $request->all())
        {
            $output = '
            <div class="form-group row">
                <div class="col-lg-2 col-md-2">
                    <a href="javascript:void();" class="btn btn-info m-r-20 hospital_discount_btn">Hospital</a>
                    <a href="javascript:void();" class="btn btn-info m-r-20 pharmacy_discount_btn">Pharmacy</a>
                </div>
            </div>
            ';
            $ipd_conslt = $this->get_ipd_consultation_row_by_ipid_uhid($data['ipid'], $data['uhid']);
            
            $ipd_services = DB::table('ipd_services')->where(['ipid'=>$data['ipid'],'uhid'=>$data['uhid']])->get();
            if(count($ipd_services)>0)
            {
                $output .= '
                <form method="post" action="/ipd/transaction/ipd-service-discount" class="hospital_discount_view" style="display:none;">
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
                    foreach($ipd_services as $ipd_service){
                        $output .= '
                            <input type="hidden" name="opd_service_receipt_no[]" value="'.$ipd_service->receipt_no.'">
                            <input type="hidden" name="ipid" value="'.$data['ipid'].'">
                            <input type="hidden" name="uhid" value="'.$data['uhid'].'">
                            
                        ';
                        $total_due_amt += @$ipd_service->ipd_service_charge;
                        $results = DB::table('ipd_service_carts')->where(['receipt_no'=>$ipd_service->receipt_no])->where('status','!=',6)->get();
                        foreach($results as $result){
                        $net_total_amt += @$result->ipd_service_charge;
                        if(true)
                        {
                            $desable_status = 'disabled';
                        }
                        
                        $output .= '
                            <tr class="odd gradeX">
                                <input type="hidden" name="ipd_service_cart_order_id[]" value="'.$result->order_id.'">
                                <td><input type="checkbox" '.$desable_status.' value="'.$result->order_id.'"></td>
                                <td>'.@get_service_master_code($result->service_master_id)->service_name.'</td>
                                <td>'.@$result->ipd_service_charge.'</td>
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
                                <input type="text" class="form-control" id="opd_total_amount"  name="opd_total_amount" placeholder="Pan Number"  value="'.$net_total_amt.'" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Scheme Amount</label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" id="scheme_amount"  name="scheme_amount" placeholder="Scheme Amount"  value="0" readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Discountable Amount </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" id="opd_discountable_amt" name="opd_discountable_amt" placeholder="Discountable Amount" value="'.$ipd_conslt->ipd_wallet_balance.'" readonly>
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
            }
            $output .= '
            <form method="post" action="/ipd/transaction/ipd-medicine-discount" class="pharmacy_discount_view" style="display:none;" autocomplete="off">
                <input type="hidden" name="_token" value="'.csrf_token().'" />
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th> Service Head	 </th>
                        <th> Total Charge		 </th>
                        <th> Discount precentage </th>
                        <th> Discount Rupees	 </th>
                        <th> Net Bill Amount     </th>
                    </tr>
                    <tr class="theade_tr_style">
                        <th colspan="5"> '.@$data['uhid'].' - '.@$data['ipid'].' </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td> Pharmacy	 </td>
                        <td> <input type="text" class="form-control" readonly="readonly" name="total_pharmacy_amt" value="'.round(@$ipd_transaction_details['totalPharmacyCharge']).'" id="total_pharmacy_amt"> </td>
                        <td> <input type="text" class="form-control" required name="pharmacy_discount_percent" id="pharmacy_discount_percent"> </td>
                        <td> <input type="text" class="form-control" required  name="pharmacy_discount_fix" id="pharmacy_discount_fix">	 </td>
                        <td> <input type="text" required class="form-control" readonly="readonly" name="pharamcy_payable_amount" id="pharamcy_payable_amount">   </td>
                    </tr>
                    </tbody>
                    </tbody>
                </table>
                <div class="form-group row">
                    <div class="col-lg-10 col-md-10"></div>
                    <div class="col-lg-2 col-md-2">
                        <input type="hidden" name="uhid" value="'.@$data['uhid'].'"> 
                        <input type="hidden" name="ipid" value="'.@$data['ipid'].'"> 
                        <button type="submit" class="btn btn-info m-r-20">Save</button>
                        <button type="reset" class="btn btn-default">Reset</button>
                    </div>
                </div> 
            </form>
            ';
        }
        $response = [
            'data' => $output,
        ];
        return json_encode($response);
    }
    function ipd_service_discount(Request $request)
    {
        if($post_data = $request->post())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data) {
                ##########  check discount already applied or not
                $result_row = Hospital_discount_approval::where(['uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['ipid'],'service_type'=>$post_data['service_type'],'service_name'=>$post_data['service_name']])->whereIn('status',[0,1])->first();
                
                if($result_row)
                {
                    return $response = [
                        'status'=>false,
                        'type'=>'error',
                        'msg'=>'Discount already Applied.',
                    ];
                }
                else
                {
                       
                    $ipd_conslt = HospitalController::get_ipd_consultation($post_data['ipid'], $post_data['uhid']);
                    $ipd_transaction_details = get_ipd_current_ipd_bill_amount_by_ipid_uhid($post_data['ipid'],$post_data['uhid']);
                    $ipdTransaction = DB::table('ipd_transactions')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid'],'transaction_type'=>'Credit','reason'=>'Add Balance'])->sum('credit_amount');
                    
                    ##########  ipd service chart details & charges
                    $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid']])->where('status','!=','6')->get();
                    $billNo = $ipd_conslt->appointment_number;
                    $total_ipd_service_charge = 0;
                    foreach($ipdServiceCarts as $cart)
                    {
                        $total_ipd_service_charge += $cart->service_charge;
                        $total_discount_amount += $cart->discount_amount;
                        $schemeDiscountAmt = $cart->service_charge - $cart->ipd_service_charge;
                        $totalSchemeDiscount += $schemeDiscountAmt;
                    }
                    ##########  ipd ot booking details & charges
                    $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount')->where(['uhid'=>$post_data['uhid'],'ipid_opid'=>$post_data['ipid'],'status'=>1])->get();
                    $totalOtCharge = 0;
                    foreach($otChargeCarts as $otChargeCart)
                    {
                        $totalOtCharge += $otChargeCart->ot_service_charge_amount;
                    }
                    $totalIpdHositalCharge = $total_ipd_service_charge + $totalOtCharge;
                    $totalHospitalChargeAfterDiscount = $ipd_transaction_details['totalHospitalChargeAfterDiscount'] + $ipd_transaction_details['totalPackageChargeAfterDiscount'];
                    $totalRefundAmount = $ipd_conslt->total_ipd_refund;
                    $totalPaidAmount = $ipd_transaction_details['totalPaidAmount'];//$ipd_conslt->total_ipd_payment;
                    $totalDiscountAmount = $ipd_transaction_details['totalHospitalDiscount'] + $ipd_conslt->ipd_discount_amount;
                    $balanceAmount = ($totalIpdHositalCharge + $totalRefundAmount)  - ($totalPaidAmount + $totalDiscountAmount);
                    $package_carts = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid'],'status'=>1])->get();

                    ##########  get ipd consultation detail
                    $hospital_discount_approval_receipt_no = get_today_order_id('IPD/DIS', 'hospital_discount_approvals');
                    $ipd_conslt = $this->get_ipd_consultation_row_by_ipid_uhid($post_data['ipid'], $post_data['uhid']);

                    if($post_data['service_name']=='service')
                    {
                        $totalHospitalChargeAfterDiscount = $totalHospitalChargeAfterDiscount;
                        $balanceAmount = $balanceAmount;
                    }
                    if($post_data['service_name']=='package')
                    {   
                        foreach($package_carts as $package_cart)
                        {
                            $total_package_amount += $package_cart->package_price;
                        }
                        $totalHospitalChargeAfterDiscount = $total_package_amount;
                        $balanceAmount = $total_package_amount;
                    }
                    if($post_data['opd_discount_percent']>100 || $post_data['opd_discount_fixed']>round($totalHospitalChargeAfterDiscount))
                    {
                        return $response = [
                            'status'=>false,
                            'type'=>'error',
                            'msg'=>'Discount Amount not More than balance Amount.',
                        ];
                    }
                    else
                    {
                        
                        if($balanceAmount>0)
                        {
                            $uhid = $post_data['uhid'];
                            $ipid = $post_data['ipid'];
                            $type = '';
                            $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'IPD'])->first();
                            
                            $ipdServiceCarts = DB::table('ipd_service_carts')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid']])->where('status','!=','6')->get();
                            $servicePackageOrderID = [];
                            
                            if($post_data['service_name']=='service')
                            {
                                foreach($ipdServiceCarts as $cart)
                                {
                                    $servicePackageOrderID[] = $cart->order_id;
                                }
                                $reason = "Hospital Service Discount";
                                $discount_percnet = $post_data['opd_discount_percent'];
                                $discount_amount = $post_data['opd_discount_fixed'];
                            }
                            if($post_data['service_name']=='package')
                            {   
                                foreach($package_carts as $package_cart)
                                {
                                    $total_package_amount += $package_cart->package_price;
                                    $servicePackageOrderID[] = $package_cart->order_id;
                                }
                                $totalHospitalChargeAfterDiscount = $total_package_amount;
                                $balanceAmount = $total_package_amount;
                                $reason = "Hospital Package Discount";
                                
                                $discount_percnet = $post_data['ipd_package_discount_percent'];
                                $discount_amount = $post_data['ipd_package_discount_fix_amt'];
                            }
                            if($discount_status->permission=='reject')
                            {
                                return $response = [
                                    'status'=>'201',
                                    'reason'=>'rejected',
                                    'msg'=>"All Discount Rejected.",
                                    'msg_status'=>'error'
                                ];
                                die();
                            }
                            if($discount_status->permission=='direct')
                            {
                                ##########  update ipd service discount if discount permission is direct
                                $distribute_service_charge = $ipdTransaction / count($ipdServiceCarts);
                                
                                foreach($ipdServiceCarts as $ipdServiceCart)
                                {
                                    ##########  if service discout amount is not empty or 0 then apply discount.
                                    $payable_service_charge = round($ipdServiceCart->ipd_service_charge - $distribute_service_charge);
                                    // $discount_amount = ($payable_service_charge * $result_row->discount_percent) / 100;
                                    $discount_amount = ($ipdServiceCart->ipd_service_charge * $post_data['opd_discount_percent']) / 100;
                                    $up['discount_status'] = 1;
                                    $up['discount_by_user_id'] = Auth()->User()->id;
                                    $up['discount_by_user_name'] = Auth()->User()->name;
                                    $up['discount_remarks'] = $post_data['remarks'];
                                    $up['discount_date'] = time();
                                    $up['discount_percent'] = $post_data['opd_discount_percent'];
                                    $up['discount_amount'] = $discount_amount;
                                    $up['discount_status'] = $dist_status ;
                                    IPD_Service_cart::where(['id'=>$ipdServiceCart->id])->update($up);
                                }
                            
                                ########## variable for modify discount status
                                $dist_status = 2;
                                $approval_status = 1;
                                $type = 'success';
                                $msg = 'Discount Apply successfully.';
                                $receipt_no = 'CACICS'.time();
                                $ipd_wallet_balance = $ipd_conslt->ipd_wallet_balance;
                                $balance_amt = $ipd_wallet_balance - $discount_amount;
                                $credit_amount = $discount_amount;
                                $debit_amount = 0;
                                $remarks = $post_data['remarks'];
                                $payment_mode = 'Cash';
                                $return_msg = 'Discount Applied Successfully.';
                                $transaction_type = 'Credit';
                                $reason = $reason;
                                $remarks = $reason;
                                $bank_id = '';
                                $cheque_date = '';
                                $check_number = '';
                                $online_payment_type_id = '';
                                $online_card_number = '';
                                $online_bank_id = '';
                                $online_reference_no = '';
                                $status = 1;
                                HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo);
                                ##########  update ipd hospital wallet balance
                                $dbup['ipd_discount_percent'] = $discount_percnet;
                                $dbup['ipd_discount_amount'] = $discount_amount;
                                $dbup['ipd_wallet_balance'] = $balance_amt;
                                $dbup['discount_status'] = $dist_status;
                                $this->update_ipd_consultation($post_data['ipid'], $post_data['uhid'], $dbup);
                             
                                $ins = new Admin_discount_approval;
                                $ins->dis_approval_rec_no = $hospital_discount_approval_receipt_no;
                                $ins->uhid = $uhid;
                                $ins->opid_ipid = $ipid;
                                $ins->service_type = $this->order_mode;
                                $ins->service_name = $post_data['service_name'];
                                $ins->cart_service_order_id = implode(', ', $servicePackageOrderID);
                                $ins->service_type = $post_data['remarks'];
                                $ins->discount_percent = $discount_percnet;
                                $ins->total_discount_amt = $discount_amount;
                                $ins->level_one_remark = $post_data['remarks'];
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
                                ########## variable for modify discount status
                                $dist_status = 1;
                                $approval_status = 0;
                                $type = 'success';
                                $msg ='Discount Go for Apprroval.';
                            }
                             ##########  insert data in ipd discount amount
                             $qr_code_name = $this->qr_code_name;
                             $qrcode=$qr_code_name.'.png';
                             $qr_code_path = 'hospital_discount';
                             for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
                             $db = new Hospital_discount_approval;
                             $db->receipt_no = $hospital_discount_approval_receipt_no;
                             $db->uhid = $post_data['uhid'];
                             $db->opid_ipid = $post_data['ipid'];
                             $db->qr_code = $qrcode;
                             $db->service_type = $this->order_mode;
                             $db->service_name = $post_data['service_name'];
                             $db->cart_service_order_id = implode(', ', $servicePackageOrderID);
                             $db->discount_percent = $discount_percnet;
                             $db->total_discount_amt = $discount_amount;
                             $db->remark = $post_data['remarks'];
                             $db->center_code = Auth()->User()->center_code;
                             $db->created_by_id = Auth()->User()->id;
                             $db->created_by_name = Auth()->User()->name;
                             $db->timestamp = time();
                             $db->status = $approval_status;
                             $db->save();
                 
                             return $response = [
                                 'status'=>true,
                                 'type'=>$type,
                                 'msg'=>$msg,
                             ];
                        }
                        else
                        {
                            return $response = [
                                'status'=>false,
                                'type'=>'error',
                                'msg'=>'Invalid Amount.',
                            ];
                        } 
                    }        
                }
            });
            if(@$transaction_qry['status']==true)
            {
                return redirect()->back()->with($transaction_qry['type'],$transaction_qry['msg']);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['type'],$transaction_qry['msg']);
            }
            
        }
    }
    // function old_ipd_service_discount(Request $request)
    // {
    //     if($post_data = $request->post())
    //     {
    //         $transaction_qry = DB::transaction(function () use ($request, $post_data) {
    //             ##########  check discount already applied or not
    //             $result_row = Hospital_discount_approval::where(['uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['ipid']])->whereIn('status',[0,1])->first();
                
    //             if($result_row)
    //             {
    //                 return $response = [
    //                     'status'=>false,
    //                     'type'=>'error',
    //                     'msg'=>'Discount already Applied.',
    //                 ];
    //             }
    //             else
    //             {
    //                 ##########  get ipd consultation detail
    //                 $hospital_discount_approval_receipt_no = get_today_order_id('IPD/DIS', 'hospital_discount_approvals');
    //                 $ipd_conslt = $this->get_ipd_consultation_row_by_ipid_uhid($post_data['ipid'], $post_data['uhid']);
    //                 if($ipd_conslt->ipd_wallet_balance>0)
    //                 {
    //                     $uhid = $post_data['uhid'];
    //                     $ipid = $post_data['ipid'];
    //                     $type = '';
    //                     $discount_status = DB::table('admin_discount_permissions')->where(['permission_type'=>'IPD'])->first();
    //                     if($discount_status->permission=='reject')
    //                     {
    //                         return $response = [
    //                             'status'=>'201',
    //                             'reason'=>'rejected',
    //                             'msg'=>"All Discount Rejected.",
    //                             'msg_status'=>'error'
    //                         ];
    //                         die();
    //                     }
    //                     if($discount_status->permission=='direct')
    //                     {
                            
    //                         ########## variable for modify discount status
    //                         $dist_status = 2;
    //                         $approval_status = 1;
    //                         $type = 'success';
    //                         $msg = 'Discount Apply successfully.';
    //                         $receipt_no = 'CACICS'.time();
    //                         $ipd_wallet_balance = $ipd_conslt->ipd_wallet_balance;
    //                         $balance_amt = $ipd_wallet_balance - $post_data['opd_discount_fixed'];
    //                         $credit_amount = $post_data['opd_discount_fixed'];
    //                         $debit_amount = 0;
    //                         $remarks = $post_data['remarks'];
    //                         $payment_mode = 'Cash';
    //                         $return_msg = 'Discount Applied Successfully.';
    //                         $transaction_type = 'Credit';
    //                         $reason = 'Hospital Discount';
    //                         $remarks = 'Add Balance';
    //                         $bank_id = '';
    //                         $cheque_date = '';
    //                         $check_number = '';
    //                         $online_payment_type_id = '';
    //                         $online_card_number = '';
    //                         $online_bank_id = '';
    //                         $online_reference_no = '';
    //                         $status = 1;
    //                         HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status);
    //                         ##########  update ipd hospital wallet balance
    //                         IPD_Consultation::where(['ip_id'=>$ipid,'member_code'=>$uhid])->update(['ipd_wallet_balance'=>$balance_amt]);
    //                         $ins = new Admin_discount_approval;
    //                         $ins->dis_approval_rec_no = $hospital_discount_approval_receipt_no;
    //                         $ins->uhid = $uhid;
    //                         $ins->opid_ipid = $ipid;
    //                         $ins->service_type = $this->order_mode;
    //                         $ins->cart_service_order_id = implode(', ', $post_data['ipd_service_cart_order_id']);
    //                         $ins->total_discount_amt = $post_data['opd_discount_fixed'];
    //                         $ins->level_one_remark = $post_data['remarks'];
    //                         $ins->level_one_status = $approval_status;
    //                         $ins->approved_by_id_level_one = Auth()->User()->id;
    //                         $ins->approved_by_name_level_one = Auth()->User()->name;
    //                         $ins->level_one_center_code = Auth()->User()->center_code;
    //                         $ins->level_one_timestamp = time();
    //                         $ins->status = $approval_status;
    //                         $ins->save();
    //                     }
    //                     if($discount_status->permission=='pending')
    //                     {
    //                         ########## variable for modify discount status
    //                         $dist_status = 1;
    //                         $approval_status = 0;
    //                         $type = 'success';
    //                         $msg ='Discount Go for Apprroval.';
    //                     }
    //                     ##########  check discount amount is vaid or not
    //                     if(number_format($post_data['opd_discount_percent'])>100 && $post_data['opd_discount_fixed']>=$ipd_conslt->ipd_wallet_balance)
    //                     {
    //                         return $response = [
    //                             'status'=>false,
    //                             'type'=>'error',
    //                             'msg' =>"Discount amount is not valid.",
    //                         ];
    //                     }
    //                     else
    //                     {
    //                         ##########  check ipd servie cart is empty or not
    //                         if($post_data['ipd_service_cart_order_id']!=null)
    //                         {
    //                             ##########  if ipd service cart not empty then update service discount
    //                             $service_wise_discount_amt = $post_data['opd_discount_fixed'] / count($post_data['ipd_service_cart_order_id']);
    //                             $service_wise_discount_percent = $post_data['opd_discount_percent'] / count($post_data['ipd_service_cart_order_id']);
    //                             for($i=0; $i<count($post_data['ipd_service_cart_order_id']); $i++)
    //                             {
    //                                 $post_data['ipd_service_cart_order_id'][$i];
    //                                 ##########  if service discout amount is not empty or 0 then apply discount.
    //                                 $service_order_id =  $post_data['ipd_service_cart_order_id'][$i];
    //                                 $up['discount_status'] = 1;
    //                                 $up['discount_by_user_id'] = Auth()->User()->id;
    //                                 $up['discount_by_user_name'] = Auth()->User()->name;
    //                                 $up['discount_remarks'] = $post_data['remarks'];
    //                                 $up['discount_date'] = time();
    //                                 $up['discount_percent'] = $service_wise_discount_percent;
    //                                 $up['discount_amount'] = $service_wise_discount_amt;
    //                                 $up['discount_status'] = $dist_status ;
    //                                 IPD_Service_cart::where(['order_id'=>$service_order_id])->update($up);
    //                             }

    //                         }
    //                         ##########  insert data in ipd discount amount
    //                         $qr_code_name = $this->qr_code_name;
    //                         $qrcode=$qr_code_name.'.png';
    //                         $qr_code_path = 'hospital_discount';
    //                         for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path);
    //                         $db = new Hospital_discount_approval;
    //                         $db->receipt_no = $hospital_discount_approval_receipt_no;
    //                         $db->uhid = $post_data['uhid'];
    //                         $db->opid_ipid = $post_data['ipid'];
    //                         $db->qr_code = $qrcode;
    //                         $db->service_type = $this->order_mode;
    //                         $db->cart_service_order_id = implode(', ', $post_data['ipd_service_cart_order_id']);
    //                         $db->total_discount_amt = $post_data['opd_discount_fixed'];
    //                         $db->remark = $post_data['remarks'];
    //                         $db->center_code = Auth()->User()->center_code;
    //                         $db->created_by_id = Auth()->User()->id;
    //                         $db->created_by_name = Auth()->User()->name;
    //                         $db->timestamp = time();
    //                         $db->status = $approval_status;
    //                         $db->save();
    //                         ##########  update ipd consultation table
    //                         $dbup['ipd_discount_percent'] = $post_data['opd_discount_percent'];
    //                         $dbup['ipd_discount_amount'] = $post_data['opd_discount_fixed'];
    //                         $dbup['discount_status'] = $dist_status;
    //                         $this->update_ipd_consultation($post_data['ipid'], $post_data['uhid'], $dbup);
    //                         return $response = [
    //                             'status'=>true,
    //                             'type'=>$type,
    //                             'msg'=>$msg,
    //                         ];
    //                     } 
    //                 }
    //                 else
    //                 {
    //                     return $response = [
    //                         'status'=>false,
    //                         'type'=>'error',
    //                         'msg'=>'Invalid Amount.',
    //                     ];
    //                 }         
    //             }
                
    //         });
    //         if(@$transaction_qry['status']==true)
    //         {
    //             return redirect()->back()->with($transaction_qry['type'],$transaction_qry['msg']);
    //         }
    //         else
    //         {
    //             return redirect()->back()->with($transaction_qry['type'],$transaction_qry['msg']);
    //         }
            
    //     }
    // }
    function ipd_medicine_discount(Request $request)
    {
        if($post_data = $request->post())
        {
            $ipd_conslt = $this->get_ipd_consultation_row_by_ipid_uhid($post_data['ipid'], $post_data['uhid']);
            $ipd_transaction_details = get_ipd_current_ipd_bill_amount_by_ipid_uhid($post_data['ipid'],$post_data['uhid']);
            $PharmacyDiscount = Hospital_pharmacy_discount_approval::where(['ipid'=>$post_data['ipid'],'uhid'=>$post_data['uhid']])->whereIn('status',[0,1])->first();
            if($PharmacyDiscount==true)
            {
                return redirect()->back()->with('error',"Discount Already Applied.");
            }
            else
            {
                if($post_data['pharmacy_discount_fix']==0 || ($post_data['pharmacy_discount_fix'] > round($ipd_transaction_details['totalPharmacyChargeAfterDiscount'])) || $ipd_conslt==false)
                {
                    return redirect()->back()->with('error',"Invalid Discount Amount.");
                }
                else
                {
                    $ins = new Hospital_pharmacy_discount_approval;
                    $ins->request_id = 'REQ'.time();
                    $ins->uhid = $post_data['uhid'];
                    $ins->ipid = $post_data['ipid'];
                    $ins->total_amount = $post_data['total_pharmacy_amt'];
                    $ins->discount_percent = $post_data['pharmacy_discount_percent'];
                    $ins->discount_amount = $post_data['pharmacy_discount_fix'];
                    $ins->after_discount_total_amt = $post_data['pharamcy_payable_amount'];
                    $ins->center_code = Auth()->User()->center_code;
                    $ins->created_by_id = Auth()->User()->id;
                    $ins->created_by_name = Auth()->User()->name;
                    $ins->timestamp = time(); 
                    $ins->save();
                    return redirect()->back()->with('success',"Pharmacy Discount Request send successfully. Please wait for approval.");
                }
            }
        }
    }
    function ipd_service_details_for_discharge_bill(Request $request)
    {
        $response = array();
        $total_debit = 0;
        $discount_amt = 0;
        $total_credit = 0;
        $member_code = $request->get('member_code');
        $ipid = $request->get('ipid');
        ##########  get ipd consultation row
        $consultation = IPD_Consultation::select('member_code','ipd_wallet_balance','ipd_pharmacy_wallet_balance','status','ipd_discount_percent','ipd_discount_amount','total_ipd_payment','ipd_wallet_balance','total_ipd_refund','company_id')->where(['member_code'=>$member_code,'ip_id'=>$ipid,'status'=>1])->first();
        $manualServices = \App\Models\IPD\IpdManualService::with(['carts'])->where([ 'ipd_consult_id' => $consultation->id, 'status' => 1])->first();
        $ipd_bill_transactions =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$member_code);
        $company_discount = DB::table('soc_billing_head_discounts')->select('company_id')->where(['company_id'=>$consultation->company_id])->first();
        
        $tpa_tracker = DB::table('mediclaim_tpa_trackers')->where(['ipid'=>$ipid,'final_submit'=>'final_submit','cancel_status'=>0])->first();

        foreach($manualServices->carts as $mCart)
        {
            $totalManualServiceCharge = $mCart->service_charge*$mCart->quantity;
        }
        
        if($tpa_tracker==true)
        {
            $tpa_tracker_approved_amount = $tpa_tracker->approved_amount;
        }
        else
        {
            $tpa_tracker_approved_amount = 0;
        }
        $tpa_tracker_service_carts = DB::table('mediclaim_tpa_tracker_service_carts')->select('ipd_service_charge')->where(['ipid'=>$ipid,'service_type'=>'service','service_by'=>'ipd'])->get();
        $tpa_tracker_cart_total_amount = 0;
        foreach($tpa_tracker_service_carts as $tpa_tracker_service_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_service_cart->ipd_service_charge;
        }
        $tpa_tracker_pharmacy_carts = DB::table('mediclaim_tpa_tracker_phamacy_carts')->select('sale_item_amount')->where(['ipid'=>$ipid,'service_by'=>'ipd'])->get();
        
        foreach($tpa_tracker_pharmacy_carts as $tpa_tracker_pharmacy_cart)
        {
            $tpa_tracker_cart_total_amount += $tpa_tracker_pharmacy_cart->sale_item_amount;
        }
        
        if($company_discount==true)
        {
            $company_discount_status = 0;
        }
        else
        {
            $company_discount_status = 1;
        }
        ##########  ipd payment 
        // $ipdTransaction_credit = DB::table('ipd_transactions')->where(['uhid'=>$member_code,'ipid'=>$ipid,'transaction_type'=>'Credit','reason'=>'Add Balance','status'=>1])->sum('credit_amount');
        $ipdTransaction_credit = HospitalController::getIpdTotalCreditAmountByIpidUhid($ipid,$member_code);
        ##########  ipd refund
        // $ipdTransaction_debit = DB::table('ipd_transactions')->where(['uhid'=>$member_code,'ipid'=>$ipid,'transaction_type'=>'debit','reason'=>'Refund Balance','status'=>1])->sum('debit_amount');
        $ipdTransaction_debit = HospitalController::getIpdTotalDebitAmountByIpidUhid($ipid,$member_code); 
        ##########  get ipd services carts
        // $ipdServiceCarts = IPD_service_cart::where(['uhid'=>$member_code,'ipid'=>$ipid])->where('status','!=',6)->groupBy('billing_head_id')->get();
        $ipdServiceCarts = HospitalController::getIpdActiveIpdServiceCarts($ipid,$member_code);
        ##########  get ipd pharmacy issue items
        // $issueToPatientCarts = DB::table('ph_intra_store_issue_to_patient_carts')->where(['uh_id'=>$member_code,'ip_id'=>$ipid,'status'=>1])->get();
        $issueToPatientCarts = HospitalController::getIpdActiveIpdPharmacyCarts($ipid,$member_code);
        ##########  calculate ipd pharmacy total amount & total discount
        $totalPhAmt = 0; $totalPhDiscountAmt=0;
        foreach($issueToPatientCarts as $issueToPatientCart)
        {
            $totalPhAmt += $issueToPatientCart->sale_item_amount;
            if($issueToPatientCart->discount_type=='percent')
            {
                $ipdPhdiscountAmt = ($issueToPatientCart->sale_item_amount * $issueToPatientCart->discount_type_amt)/100;
                $totalPhDiscountAmt += $ipdPhdiscountAmt;
            } 
        }
        ########## check ipd service cart is empty or not if not empty then show data
        if($ipdServiceCarts)
        {
            $output = '';
            $output .= '
                Service Details
                <table class="table table-striped table-hover full-width"
                id="example4">
                <thead>
                    <tr class="theade_tr_style">
                        <th>Sr No</th>
                        <th> Billing Head	 </th>
                        <th> Net Charge </th>
                    </tr>
                </thead>
                <tbody id="cart_tbody">
            ';
            $i=1;
            $total_service_charge = 0;
            $total_service_discount  = 0;
            $totalSchemeDiscount = 0;
            if(count($ipdServiceCarts)>0)
            {
                ########## loop for show total amount service head wise group by service head
                foreach($ipdServiceCarts as $ipdServiceCart)
                {
                    $total_service_discount += $ipdServiceCart->service_discount;
                    $billingHeadTotalAmt=0;
                    $carts = IPD_service_cart::where(['uhid'=>$member_code,'ipid'=>$ipid,'billing_head_id'=>$ipdServiceCart->billing_head_id])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
                    ##########  loop for get opd total cart amount & total discount
                    foreach($carts as $cart)
                    {
                        $schemeDiscountAmt = $cart->service_charge - $cart->ipd_service_charge;
                        $totalSchemeDiscount += $schemeDiscountAmt;
                        $billingHeadTotalAmt += $cart->service_charge;
                    }
                    $total_service_charge += $billingHeadTotalAmt;
                    
                    
                    $output .= '
                        <tr class="odd gradeX">
                            <td>'.$i++.'</td>
                            <td>'.@get_billing_head($ipdServiceCart->billing_head_id)->name.'</td>
                            <td>'.$billingHeadTotalAmt.'</td>
                    
                        </tr>
                    ';
                }
                ##########  ipd ot charge list & charge calculation
                $otCharges = DB::table('ot_charge_posts')->select('ot_post_id','uhid','ipid_opid','status','service_master_name','discount_amount')->where(['uhid'=>$member_code,'ipid_opid'=>$ipid,'status'=>1])->get();
                $totalOtCharge = 0; $totalOtDiscount =0;
                foreach($otCharges as $otCharge)
                {
                    $totalOtDiscount += $otCharge->discount_amount;
                    $otChargeCarts = DB::table('ot_charge_post_carts')->select('ot_post_id','uhid','ipid_opid','service_master_code','created_at','service_master_name','ot_service_charge_amount')->where(['ot_post_id'=>$otCharge->ot_post_id,'uhid'=>$member_code,'ipid_opid'=>$ipid,'status'=>1])->get();
                    foreach($otChargeCarts as $otChargeCart)
                    {
                        $totalOtCharge += $otChargeCart->ot_service_charge_amount;
                    }
                }
                
                
                ##########  ipd package list & charge calculation
                $childPackages = DB::table('ipd_tpa_pacakage_carts')->where(['uhid'=>$member_code, 'ipid'=>$ipid])->orderBy('mediclaim_surgical_package_name')->where('status','!=',2)->get();
                foreach($childPackages as $childPackage)
                {
                    $totalPackageCharge += $childPackage->package_price;
                    $totalPackagediscount += $childPackage->discount_amount;
                }
                $output .= '
                        <tr class="odd gradeX">
                            <td>'.$i++.'</td>
                            <td>Package Charge</td>
                            <td>'.$totalPackageCharge.'</td>
                    
                        </tr>
                    ';
                $totalIpdHospitalCharge = $totalOtCharge + $total_service_charge;
                $output .= '
                    <tr class="odd gradeX">
                        <td></td>
                        <td>Total</td>
                        <td>'.($total_service_charge + $totalPackageCharge).'</td>
                
                    </tr>
                ';
            }
            else
            {
            $output .= '
                    <tr class="odd gradeX">
                        <td colspan="3">
                            No Service added yet !!!
                        </td>
                    </tr>
                ';
            }
           
            $output .= '</tbody>
            </table>';
              
            // if(round($totalIpdHospitalCharge + $totalPhAmt)>round($totalPackageCharge))
            // {
            //     $totalHospitalServiceCharge = $totalIpdHospitalCharge;
            //     $totalHospitalDiscount = $consultation->ipd_discount_amount + $totalSchemeDiscount;
            //     $totalPharmacyCharge = $totalPhAmt;
            //     $totalPharmacyDiscountAmt = $totalPhDiscountAmt;
            //     $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
            //     $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
            //     $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount;
            //     $totalPaidAmount = $ipdTransaction_credit;
            //     $totalRefundAmount = $ipdTransaction_debit;
            //     $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            //     $totalDueAmount = $totalNetCharge - $patientBalanceAMount;
            // }
            // if(round($totalPackageCharge) > round($totalIpdHospitalCharge + $totalPhAmt))
            // {
            //     $totalHospitalServiceCharge = $totalIpdHospitalCharge;
            //     $totalHospitalDiscount = $consultation->ipd_discount_amount + $totalSchemeDiscount;
            //     $totalPharmacyCharge = $totalPhAmt;
            //     $totalPharmacyDiscountAmt = $totalPhDiscountAmt;
            //     $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
            //     $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
            //     $totalNetCharge = $totalPackageCharge;
            //     $totalPaidAmount = $ipdTransaction_credit;
            //     $totalRefundAmount = $ipdTransaction_debit;
            //     $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            //     $totalDueAmount = $totalNetCharge - $patientBalanceAMount;
            // }
            // echo $totalWriteOfAmount = $consultation->write_of_amount;
            // echo "<br>";
            // echo $totalPackageCharge = $totalPackageCharge;
            // echo "<br>";
            // echo $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
            // echo "<br>";
            // echo $totalHospitalServiceCharge = $totalIpdHospitalCharge;
            // echo "<br>";
            // echo $totalHospitalDiscount = $consultation->ipd_discount_amount + $totalSchemeDiscount + $totalOtDiscount;
            // echo "<br>";
            // echo $totalPharmacyCharge = $totalPhAmt;
            // echo "<br>";
            // echo $totalPharmacyDiscountAmt = $totalPhDiscountAmt;
            // echo "<br>";
            // echo $totalHospitalChargeAfterDiscount = $totalHospitalServiceCharge - $totalHospitalDiscount;
            // echo "<br>";
            // echo $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
            // echo "<br>";
            // echo $totalNetCharge = $totalHospitalChargeAfterDiscount + $totalPharmacyChargeAfterDiscount + $totalPackageCharge;
            // echo "<br>";
            // echo $totalPaidAmount = $ipdTransaction_credit;
            // echo "<br>";
            // echo $totalRefundAmount = $ipdTransaction_debit;
            // echo "<br>";
            // echo $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            // echo "<br>";
            // echo $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
            
            
            $totalWriteOfAmount = $consultation->write_of_amount;
            $totalPackageCharge = $totalPackageCharge;
            $totalPackagediscount = $totalPackagediscount;
            $totalPackageChargeAfterDiscount = $totalPackageCharge - $totalPackagediscount;
            $totalTpaTrackerApproveAmount = $tpa_tracker_approved_amount;
            $totalHospitalServiceCharge = $totalOtCharge + $total_service_charge + $totalManualServiceCharge;
            $totalHospitalDiscount = $consultation->ipd_discount_amount + $totalSchemeDiscount + $totalOtDiscount;
            $totalPharmacyCharge = $totalPhAmt;
            $totalPharmacyDiscountAmt = $totalPhDiscountAmt;
            $totalHospitalChargeAfterDiscount = round($totalHospitalServiceCharge) - round($totalHospitalDiscount);
            $totalPharmacyChargeAfterDiscount = $totalPharmacyCharge - $totalPharmacyDiscountAmt;
            $totalNetCharge = round($totalHospitalChargeAfterDiscount) + round($totalPharmacyChargeAfterDiscount);
            // 30/04/2024: as per sandeep sir, agar approval amount jada hai to phir uspe discount, refund, payment allow nahi hoga. jo approval amount hai vahi bill amount rahega.
            if($tpa_tracker==true)
            {
                if($tpa_tracker_approved_amount > ($tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount))
                {
                    $totalNetCharge = $tpa_tracker_approved_amount;
                }
                else
                {
                    $totalNetCharge =  $tpa_tracker_cart_total_amount + $totalPackageChargeAfterDiscount;
                }
               
                
                $total_tds_credit_amount = $total_tds_credit_amount;
                $totalPaidAmount = $ipdTransaction_credit;
                $totalRefundAmount = $ipdTransaction_debit;
                // $patientBalanceAMount = $totalNetCharge;
                // $totalDueAmount = round($totalNetCharge);
                // 01/06/2024 as per sandeep sir paid amount discount amount will be added in tpa bill amount
                $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
                $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
            }
            else
            {
                $totalNetCharge = $totalNetCharge;
                $totalPaidAmount = $ipdTransaction_credit;
                $totalRefundAmount = $ipdTransaction_debit;
                $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
                $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
            }
            // if($totalNetCharge > $totalPackageChargeAfterDiscount)
            // {
            //     $totalNetCharge = $totalNetCharge;
            // }
            // else
            // {
            //     $totalNetCharge = $totalPackageChargeAfterDiscount;
            // }
            ########################################################################################################
            // $totalPaidAmount = $ipdTransaction_credit;
            // $totalRefundAmount = $ipdTransaction_debit;
            // $patientBalanceAMount = $totalPaidAmount - $totalRefundAmount;
            // $totalDueAmount = round($totalNetCharge) - round($patientBalanceAMount) - round($totalWriteOfAmount);
            $response = [
                'status'=>200,
                'table_data' =>$output,
                'totalHospitalServiceCharge' => round($ipd_bill_transactions['totalHospitalServiceCharge']).'.00',
                'totalHospitalDiscount' => round($ipd_bill_transactions['totalHospitalDiscount']).'.00',
                'totalPharmacyCharge' => round($ipd_bill_transactions['totalPharmacyCharge']).'.00',
                'totalPharmacyDiscountAmt' => round($ipd_bill_transactions['totalPharmacyDiscountAmt']).'.00',
                'totalNetCharge' => round($ipd_bill_transactions['totalNetCharge']).'.00',
                'totalTpaTrackerApproveAmount' => round($ipd_bill_transactions['totalTpaTrackerApproveAmount']).'.00',
                'totalPaidAmount' => round($ipd_bill_transactions['totalPaidAmount']).'.00',
                'totalRefundAmount' => round($ipd_bill_transactions['totalRefundAmount']).'.00',
                'totalDueAmount' => round($ipd_bill_transactions['totalDueAmount']).'.00', 
                'totalIpdPackageAmount' => round($ipd_bill_transactions['totalPackageCharge']).'.00',
                'totalIpdPackageDiscount' => round($ipd_bill_transactions['totalPackageDiscount']).'.00',
                'totalIpdPackageAmountAfterDiscount' => round($ipd_bill_transactions['totalPackageChargeAfterDiscount']).'.00',
                'company_discount_status' => $company_discount_status,
                
            ];
        } 
        return json_encode($response);

    }
    function discharge_ipd_patient(Request $request)
    {
        if($post_data = $request->all())
        {
            $transaction_qry = DB::transaction(function () use ($request, $post_data) {
                ##########  check uhid & ipid is valid or not
                $consultation = IPD_Consultation::where(['member_code'=>$post_data['uhid'],'ip_id'=>$post_data['ipid'],'status'=>1])->first();
                $companyDtl = get_company_by_id($consultation->company_id);
                if($consultation==true)
                {
                    $nursingReturn = Ph_intra_store_return_from_patient::where([
                        'ip_id'=> $consultation->ip_id,
                        'return_from' => 'nursing',
                        'status' => 0
                    ])->exists();

                    if ($nursingReturn) {
                        return [
                            'status' => false,
                            'type'   => 'error',
                            'msg'    => "Patient has Nursing Return medicines pending. Please clear before proceeding.",
                        ];
                    }

                    $nursingReject = NursingCareIpdPharmacy::where([
                        'ipid' => $consultation->ip_id,
                        'post_status' => 'reject',
                        'return_status' => 0,
                        'status'=>2
                    ])->exists();

                    if ($nursingReject) {
                        return [
                            'status' => false,
                            'type'   => 'error',
                            'msg'    => "Patient has Nursing Rejected medicines pending. Please clear before proceeding.",
                        ];
                    }

                    $nursingIssue = NursingCareIpdPharmacy::where([
                        'ipid' => $consultation->ip_id,
                        'status' => 1
                    ])->exists();

                    if ($nursingIssue) {
                        return [
                            'status' => false,
                            'type'   => 'error',
                            'msg'    => "Patient has Nursing Issued medicines pending. Please clear before proceeding.",
                        ];
                    }
                    
                    $mrd_discharge_summary = DB::table('mrd_discharge_summaries')->where(['uhid'=>$post_data['uhid'],'opid_ipid'=>$post_data['ipid']])->first();
                    $tpa_tracker = DB::table('mediclaim_tpa_trackers')->where(['ipid'=>$consultation->ip_id,'uhid'=>$consultation->member_code,'cancel_status'=>0])->first();
                    if($mrd_discharge_summary==true || $post_data['discharge_without_summary']=='on')
                    {
                        $ipd_bill_transactions =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($consultation->ip_id,$consultation->member_code);
                        $total_ipd_balance = round($consultation->ipd_wallet_balance + $consultation->ipd_pharmacy_wallet_balance);
                        ########## if uhid & ipid is matched then check balance
                        if(round($ipd_bill_transactions['totalDueAmount'])==0 || $companyDtl->discharge_on_due_amt=='true' || round($ipd_bill_transactions['totalDueAmount'])==$tpa_tracker->approved_amount || $consultation->consultation_type=="external")
                        {
                            ##########  set validation for discharge
                            $validated = $request->validate([
                                'remarks' => 'required',
                            ]);
                            ########## if patient balance is clear then update discharge patient
                            $update['discharge_bill_no'] = 'CACICR'.time();
                            $update['discharge_type_id'] = $mrd_discharge_summary->nature_of_discharge;
                            $update['discharge_remarks'] = $post_data['remarks'];
                            $update['discharge_user_id'] = Auth()->User()->id;
                            $update['discharge_user_name'] = Auth()->User()->name;
                            $update['update_timestamp'] = time();
                            $update['status'] = 3;
                           
                            IPD_Consultation::where(['member_code'=>$post_data['uhid'],'ip_id'=>$post_data['ipid'],'status'=>1])->update($update);
                            if($consultation->consultation_type=='internal')
                            {
                                ##########  disharge summary url for sms
                                // $patient_summary = url('patient-summary/'.$mrd_discharge_summary->short_url);
                                ##########  send sms after discharge
                                $mobile = get_patient_selected_row_by_patient_code($consultation->member_code)->mobile;
                                // $msg = "Discharge Uhid".str_replace('UHID','',$consultation->member_code)." Please click on the link to download your discharge summary United medicity";
                                if($mrd_discharge_summary)
                                {
                                    $patient_name = get_patient_selected_row_by_patient_code($consultation->member_code)->first_name.' '.get_patient_selected_row_by_patient_code($consultation->member_code)->middle_name.' '.get_patient_selected_row_by_patient_code($consultation->member_code)->last_name;
                                    $sms_url = url('/discharge-invoice/'.$mrd_discharge_summary->timestamp);
                                    // $msg = "Dear Mrs.$patient_name, your report is ready. Kindly collect it from us or download from {#var#}. Your Login ID is $consultation->member_code united medicity";
                                    $ipid = $post_data['ipid'];
                                    $msg = "Dear $patient_name, your ipid: $ipid Please click on the link $sms_url to download your discharge summary. UNIRMS";
                                    // $old_msg = "Dear $patient_name, your ipid: $ipid Please click on the link $sms_url to download your discharge summary United medicity";
                                    send_mobile_sms($mobile,$msg);
                                }
                            }
                            ##########  after discharge patient active bed which is alot discharge patient
                            $bed_id = $consultation->bed_id;
                            $update_data['status'] = 1;
                            $this->update_bed_master($bed_id, $update_data);
                            $new_uhid = str_replace('_','/',$post_data['uhid']);
                            $new_ipid = str_replace('_','/',$post_data['ipid']);
                            $other_url = '/ipd/ipd-discharge-bill-print/'.$new_uhid.'/'.$new_ipid;
                            return $response = [
                                'status'=>true,
                                'type'=>'success',
                                'msg'=>'Patient discharge Successfully.',
                                'other_url'=>$other_url,
                            ];
                        }
                        else
                        {
                            return $response = [
                                'status'=>false,
                                'type'=>'error',
                                'msg'=>"Patient Balance ".round($ipd_bill_transactions['totalDueAmount'])." amount is Pending, Please Clear Balance Amount.",
                            ];
                        }
                    }
                    else
                    {
                        return $response = [
                            'status'=>false,
                            'type'=>'error',
                            'msg'=>'Please Complete Discharge summary first.',
                        ];
                    }                
                }
            });
            if(@$transaction_qry['status']==true)
            {

                return redirect()->back()->with([$transaction_qry['type']=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with($transaction_qry['type'],$transaction_qry['msg']);
            }
        }
    }
    function ipd_discharge_bill_print(Request $request,$uhid, $ipid,$test='')
    {
        $page_data = get_current_page_data();
        $uhid = str_replace('_','/',$uhid);
        $ipid = str_replace('_','/',$ipid);
        $result =IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $page_data['service'] = IPD_service_cart::where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_id')->get();
        ##########################
        // Fetch manual services
        $manualServices = \App\Models\IPD\IpdManualService::with(['carts.doctor'])->where([
            'ipd_consult_id' => $result->id,
            'status' => 1
        ])->get();

        // Fetch IPD service carts
        $ipdServices = IPD_service_cart::where([
            'uhid' => $uhid,
            'ipid' => $ipid,
        ])->where('status','!=',6)->where('cancellation_receipt_no',null)->get();
        
        // Prepare manual carts as Eloquent-like objects to avoid stdClass issues
        $manualCarts = collect(); // empty collection

        foreach($manualServices as $manualService) {
            $carts = $manualService->carts->map(function($item) {
                return new IPD_service_cart([
                    'id' => $item->id,
                    'billing_head_id' => $item->billing_head_id,
                    'service_head_id' => $item->service_head_id,
                    'service_master_id' => $item->service_master_id,
                    'service_name' => $item->service_name,
                    'service_code' => $item->service_code,
                    'service_charge' => $item->service_charge,
                    'ipd_service_charge' => $item->service_charge,
                    'quantity' => $item->quantity > 0 ? $item->quantity : 1,
                    'doctor_code' => $item->doctor_code ?? null,
                    'doctor' => $item->doctor ?? null,
                    'created_at' => $item->created_at,
                    'is_manual' => true
                ]);
            });

            $manualCarts = $manualCarts->merge($carts);
        }
    
        // Prepare IPD services
        $ipdServices = $ipdServices->map(function($s) {
            $companyId = $s->company_id;
            $serviceMaster = DB::table('service_masters')
                ->select('id','service_name')
                ->where('sm_code', $s->service_master_id)
                ->first();

            $s->service_name = $serviceMaster->service_name ?? $s->service_master_id;
            $s->created_at = $s->created_at;

            // SOC code
            $socServiceRow = DB::table('soc_services')
                ->select('code')
                ->where([
                    'company_id' => $companyId,
                    'billing_head_id' => $s->billing_head_id,
                    'service_head_id' => $s->service_head_id,
                    'service_master_id' => $serviceMaster->id ?? 0,
                    'ward_id' => $s->ward_master_id
                ])
                ->first();


            $s->soc_code = $socServiceRow->code ?? null;
            $s->is_manual = false;
            $s->quantity = $s->quantity > 0 ? $s->quantity : 1; // avoid division by zero
            $s->created_at = $s->timestamp ? date("Y-m-d H:i:s", $s->timestamp) : null;
            return $s;
        });
        
        // Merge both collections
        $allServices = $ipdServices->merge($manualCarts);

        // Group by billing head
        $page_data['groupedServices'] = $allServices->groupBy('billing_head_id');
       
        ##########################
        $page_data['ipd_bill_details'] = HospitalController::modified_get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid);
        $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
        $addmissionDate = $result->created_at;
        if($addmissionDate > $conditionDate)
        {
            return view('ipd/ipd_discharge_bill_print',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
        }
        else
        {
            return view('ipd/old_ipd_discharge_bill_print',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
        }
    }
    function discharge_invoice(Request $request,$timestamp)
    {
        $result = DB::table('mrd_discharge_summaries')->where(['timestamp'=>$timestamp])->first();
        $drug_davs = DB::table('mrd_discharge_summary_drug_advices')->where(['mrd_discharge_summary_id'=>$result->id])->get();
        return view('mrd/discharge_summary_print',['result'=>$result,'drug_davs'=>$drug_davs]);
        // $page_data = get_current_page_data();
        // $uhid = str_replace('_','/',$uhid);
        // $ipid = str_replace('_','/',$ipid);
        // $result =IPD_Consultation::where(['timestamp'=>$timestamp,'status'=>3])->first();
        // if($result)
        // {
        //     $page_data['service'] = IPD_service_cart::where(['uhid'=>$result->member_code, 'ipid'=>$result->ip_id])->groupBy('billing_head_id')->get();
        //     $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
        //     $addmissionDate = $result->created_at;
        //     if($addmissionDate > $conditionDate)
        //     {
        //         return view('ipd/ipd_discharge_bill_print',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
        //     }
        //     else
        //     {
        //         return view('ipd/old_ipd_discharge_bill_print',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
        //     }
        // }
    }
    function pharmacy_detail_bill_invoice(Request $request,$uhid, $ipid)
    {
        $page_data = get_current_page_data();
        $uhid = str_replace('_','/',$uhid);
        $ipid = str_replace('_','/',$ipid);
        $result =IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $page_data['medicine'] = DB::table('ph_intra_store_issue_to_patient_carts')->where(['uh_id'=>$uhid,'ip_id'=>$ipid,'status'=>1])->get();
        return view('ipd/pharmacy_detail_bill_invoice',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
    }
    function dischage_bill_invoice(Request $request,$uhid, $ipid)
    {
        $page_data = get_current_page_data();
        $uhid = str_replace('_','/',$uhid);
        $ipid = str_replace('_','/',$ipid);
        $result =IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $page_data['service'] = IPD_service_cart::where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_id')->selectRaw('*, sum(ipd_service_charge) as service_charge')->get();
        $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
        $addmissionDate = $result->created_at;
        if($addmissionDate > $conditionDate)
        {
            $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $uhid);
        }
        else
        {
            $ipd_bill_transaction_detail = HospitalController::old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $uhid);
        }
        $page_data['trxns'] = IPD_transaction::where(['uhid'=>$uhid,'ipid'=>$ipid,'status'=>1])->get();
        return view('ipd/dischage_bill_invoice',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid,'ipd_bill_transaction_detail'=>$ipd_bill_transaction_detail]);
    }
    function discharge_slip_invoice(Request $request,$uhid, $ipid)
    {
        $page_data = get_current_page_data();
        $uhid = str_replace('_','/',$uhid);
        $ipid = str_replace('_','/',$ipid);
        $result =IPD_Consultation::where(['member_code'=>$uhid,'ip_id'=>$ipid])->first();
        $page_data['service'] = IPD_service_cart::where(['uhid'=>$uhid, 'ipid'=>$ipid])->groupBy('billing_head_id')->get();
        return view('ipd/discharge_slip_invoice',['page_data'=>$page_data,'result'=>$result,'ipid'=>$ipid,'uhid'=>$uhid]);
    }
    function clinical_discharge(Request $request)
    {
        $page_data = get_current_page_data();
        $results = MasterIPDController::get_admitted_patient_by_user_type();
        return view('ipd/clinical_discharge',['results'=>$results,'page_data'=>$page_data]);
    }
    function company_change(Request $request)
    {
        if($post_data = $request->post())
        {
            ##########  change date format  
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            #########   get ipd consultation row
            $consultation = $this->get_ipd_consultation_row_by_ipid_uhid($post_data['ipid'], $post_data['uhid']);
            #########   get ipd services by ipid uhid and between dates
            $services = IPD_service::where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid']])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            // $services = IPD_service::where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid']])->orderBy('id','DESC')->get();        
            if(count($services)>0)
            {
                $total_ipd_charge = 0;
                foreach($services as $service)
                {
                    $service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid'],'receipt_no'=>$service->receipt_no])->whereBetween('created_at',[$from_date,$to_date])->get();
                    
                    foreach($service_carts as $service_cart)
                    {
                        $service_master_row = DB::table('service_masters')->where(['sm_code'=>$service_cart->service_master_id])->first();
                        $sub_ward_row = DB::table('sub_wards')->where(['id'=>$post_data['to_sub_ward_id']])->first();
                        ##########  check company is dependent or not
                        $company = get_company_by_id($post_data['to_company_id']);
                        if($company->dependent==NULL || $company->dependent=='')
                        {
                            $company_id = $post_data['to_company_id'];
                        }
                        else
                        {
                            $company_id = $company->dependent;
                        }
                        ##########  get service charge as per request company id & ward Master id
                        $soc_service = DB::table('soc_services')->where(['company_id'=>$company_id,'billing_head_id'=>$service_cart->billing_head_id,'service_head_id'=>$service_cart->service_head_id,'service_master_id'=>$service_master_row->id,'ward_id'=>$sub_ward_row->ward_master_id])->first();
                        ########## get soc service master discount
                        $soc_service_master_discount = DB::table('soc_service_master_discounts')->where(['company_id'=>$company_id,'billing_head_id'=>$service_cart->billing_head_id,'service_head_id'=>$service_cart->service_head_id,'service_master_id'=>$service_master_row->id,'ward_master_id'=>$sub_ward_row->ward_master_id])->first();
                        ##########  calculate soc master discount
                        if(@$soc_service_master_discount->discount_type==null || $soc_service_master_discount->discount_type=='')
                        {
                            $net_soc_charge = @$soc_service->soc_charge;
                        }
                        else
                        {
                            if(@$soc_service_master_discount->discount_type=='percent')
                            {
                            $discount_amt = ($soc_service->soc_charge * @$soc_service_master_discount->discount_amt)/100;
                            $net_soc_charge = $soc_service->soc_charge - $discount_amt;
                            }
                            if(@$soc_service_master_discount->discount_type=='fixed')
                            {
                            $discount_amt = @$soc_service_master_discount->discount_amt;
                            $net_soc_charge = $soc_service->soc_charge - $discount_amt;
                            }
                        }
                        ##########  if we get service charge then update service as per ipid & uhid
                        if($soc_service)
                        {
                            ##########  calculate service charge with service quantity
                            $net_soc_charge = $net_soc_charge*$service_cart->qunatity;
                            ##########  update ipd transaction table
                            $ipdTxn['debit_amount'] = $net_soc_charge;
                            DB::table('ipd_transactions')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid'],'receipt_no'=>$service->receipt_no,'debit_amount'=>$service_cart->ipd_service_charge,'transaction_type'=>'Debit','status'=>1])->update($ipdTxn);
                            ##########  update patient company, ward, service charge in ipd service cart table
                            $up['company_id'] = $post_data['to_company_id'];
                            $up['ward_master_id'] = $post_data['to_sub_ward_id'];
                            $up['service_charge'] = $soc_service->soc_charge*$service_cart->qunatity;
                            $up['ipd_service_charge'] = $net_soc_charge;
                            IPD_service_cart::where(['order_id'=>$service_cart->order_id])->update($up);
                            $total_ipd_charge += $net_soc_charge;
                        }
                    }
                }
            }   
            ##########  after change compnay insert data in ipd_company_ward_changes
            $ins = new IPD_company_ward_change;
            $ins->order_no = time();
            $ins->uhid = $post_data['uhid'];
            $ins->ipid = $post_data['ipid']; 
            $ins->old_company_id = $consultation->company_id;
            $ins->old_company_name = $consultation->company_name; 
            $ins->old_sub_ward_id = $consultation->sub_ward_id; 
            $ins->old_sub_ward_name = get_sub_ward_by_id($consultation->sub_ward_id)->name; 
            $ins->new_company_id = $post_data['to_company_id']; 
            $ins->new_company_name = get_company_by_id($post_data['to_company_id'])->credit_compay; 
            $ins->new_sub_ward_id = $post_data['to_sub_ward_id']; 
            $ins->new_sub_ward_name = get_sub_ward_by_id($post_data['to_sub_ward_id'])->name; 
            $ins->from_date = $post_data['from_date'];
            $ins->to_date = $post_data['to_date'];
            $ins->remarks = $post_data['remarks'];
            $ins->center_code = Auth()->User()->center_code;
            $ins->created_by_id = Auth()->User()->id;
            $ins->created_by_name = Auth()->User()->name;
            $ins->timestamp = time(); 
            $ins->save();
            ##########  get ipd total paid amount
            $ipdTxnPaid = DB::table('ipd_transactions')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid']])->selectRaw("SUM(credit_amount) as  total_credit_amount")->where(['transaction_type'=>'Debit'])->get();
            ########## get ipd total cancel service amount
            $ipdCanSerCart = DB::table('ipd_service_carts')->where(['uhid'=>$post_data['uhid'],'ipid'=>$post_data['ipid']])->selectRaw("SUM(ipd_service_charge) as  total_ipd_service_charge")->where(['status'=>6])->get();
            
            ##########  after inserting data change ipd consultation company & sub ward as per ipid & uhid
            $upI['company_id'] = $post_data['to_company_id'];
            $upI['company_name'] = get_company_by_id($post_data['to_company_id'])->credit_compay;
            // $upI['sub_ward_id'] = $post_data['to_sub_ward_id'];
            $upI['ipd_wallet_balance'] = $total_ipd_charge - ($ipdTxnPaid[0]->total_credit_amount + $ipdCanSerCart[0]->total_ipd_service_charge);
            // dd($upI);
            IPD_Consultation::where(['ip_id'=>$post_data['ipid'], 'member_code'=>$post_data['uhid']])->update($upI);
            return redirect()->back()->with('success','Company & ward Changed Successfully.');
            
        }
        else
        {
            $page_data = get_current_page_data();
            $page_data['store_url'] = '';
            return view('ipd/company_change',['page_data'=>$page_data]);
        }
    }
    function doctor_transfer(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = '';
        return view('ipd/doctor_transfer',['page_data'=>$page_data]);
    }
    function store_doctor_transfer(Request $request)
    {
        if($post_data = $request->all())
        {
            #########   get ipd consultation row
            $consultation = $this->get_ipd_consultation_row_by_ipid_uhid($post_data['ipid'], $post_data['uhid']);
            if($consultation==true)
            {
                ##########  after change compnay insert data in ipd_company_ward_changes
                $ins = new Ipd_Doctor_Transfer;
                $ins->order_no = time();
                $ins->uhid = $post_data['uhid'];
                $ins->ipid = $post_data['ipid']; 
                $ins->patient_name = $consultation->patient_full_name; 
                $ins->old_department_id = $consultation->department_id;
                $ins->old_department_name = $consultation->department_name; 
                $ins->old_doctor_code = $consultation->doctor_id; 
                $ins->old_doctor_name = get_member_by_code($consultation->doctor_id)->first_name.' '.get_member_by_code($consultation->doctor_id)->middle_name.' '.get_member_by_code($consultation->doctor_id)->last_name; 
                $ins->new_department_id = $post_data['department_id']; 
                $ins->new_department_name = get_hospital_sub_department_by_id($post_data['department_id'])->name; 
                $ins->new_doctor_code = $post_data['doctor_code']; 
                $ins->new_doctor_name = get_member_by_code($post_data['doctor_code'])->first_name.' '.get_member_by_code($post_data['doctor_code'])->middle_name.' '.get_member_by_code($post_data['doctor_code'])->last_name;  
                $ins->remarks = $post_data['remarks'];
                $ins->center_code = Auth()->User()->center_code;
                $ins->created_by_id = Auth()->User()->id;
                $ins->created_by_name = Auth()->User()->name;
                $ins->timestamp = time(); 
                $ins->save();
                ##########  after inserting data change ipd consultation company & sub ward as per ipid & uhid
                $upI['department_id'] = $post_data['department_id'];
                $upI['department_name'] = get_hospital_sub_department_by_id($post_data['department_id'])->name; 
                $upI['doctor_id'] = $post_data['doctor_code'];
                IPD_Consultation::where(['ip_id'=>$post_data['ipid'], 'member_code'=>$post_data['uhid']])->update($upI);
                return redirect()->back()->with('success','Department & Doctor Changed Successfully.');
            }
            else
            {
                return redirect()->back()->with('error','Invalid Ipid or Uhid.');
            }
        }
    }
    function ipd_bill_clearance(Request $request)
    {
        
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_Consultation::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['ipid'] != '')
            {
                $query->where(['ip_id'=>$post_data['ipid']]);
            }
            if($post_data['ipid'])
            {
                $results = $query->select('appointment_number','member_code','ip_id','patient_full_name','bed_name','sub_ward_id','company_name','doctor_id','department_name','created_at')->where(['status'=>3,'consultation_type'=>'internal'])->orderBy('id','DESC')->get();
            }
            else
            {
                $results = $query->select('appointment_number','member_code','ip_id','patient_full_name','bed_name','sub_ward_id','company_name','doctor_id','department_name','created_at')->whereBetween('created_at',[$from_date,$to_date])->where(['status'=>3])->where(['consultation_type'=>'internal'])->orderBy('id','DESC')->get();
            }
            
            $response_data = [];
            foreach($results as $result)
            {
                $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
                $addmissionDate = $result->created_at;
                if($addmissionDate > $conditionDate)
                {
                    $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                }
                else
                {
                    $ipd_bill_transaction_detail = HospitalController::old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                }
                // $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                $response_data[] = [
                    'appointment_number'=>$result->appointment_number,
                    'uhid' => $result->member_code,
                    'ipid' => $result->ip_id,
                    'patient_name'=>$result->patient_full_name,
                    'bed'=>$result->bed_name,
                    'ward'=>$result->sub_ward_id,
                    'company'=>$result->company_name,
                    'doctor'=>$result->doctor_id,
                    'department'=>$result->department_name,
                    'doa'=>$result->created_at,
                    'hospital_amount'=>$ipd_bill_transaction_detail['totalHospitalServiceCharge'],
                    'hospital_discount'=>$ipd_bill_transaction_detail['totalHospitalDiscount'],
                    'packageCharge'=>$ipd_bill_transaction_detail['totalPackageCharge'],
                    'packageDiscount'=>$ipd_bill_transaction_detail['totalPackageDiscount'],
                    'pharmacy_amount'=>$ipd_bill_transaction_detail['totalPharmacyCharge'],
                    'pharmacy_discount'=>$ipd_bill_transaction_detail['totalPharmacyDiscountAmt'],
                    'bill_amount'=>$ipd_bill_transaction_detail['totalNetCharge'],
                    'totalTdsAmount'=>$ipd_bill_transaction_detail['totalTdsAmount'],
                    'paid_amount'=>$ipd_bill_transaction_detail['totalPaidAmount'],
                    'refund_amount'=>$ipd_bill_transaction_detail['totalRefundAmount'],
                    'write_off_amount'=>$ipd_bill_transaction_detail['write_of_amount'],
                    'outstanding_amount'=>$ipd_bill_transaction_detail['totalDueAmount'],
                ];   
            }
            // dd($response_data);
            return view('ipd/ipd_bill_clearance',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'response_data'=>$response_data]);
        }
        else
        {
            $response_data = [];
            return view('ipd/ipd_bill_clearance',['results'=>$results,'page_data'=>$page_data,'response_data'=>$response_data]);
        }
    }
    function old_ipd_clearance(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_Consultation::query();
            if($post_data['company_id'] != '')
            {
                $query->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['department_id'] != '')
            {
                $query->where(['department_id'=>$post_data['department_id']]);
            }
            if($post_data['ipid'] != '')
            {
                $query->where(['ip_id'=>$post_data['ipid']]);
            }
            if($post_data['ipid'])
            {
                $results = $query->select('appointment_number','member_code','ip_id','patient_full_name','bed_name','sub_ward_id','company_name','doctor_id','department_name','created_at')->where(['status'=>3])->orderBy('id','DESC')->get();
            }
            else
            {
                $results = $query->select('appointment_number','member_code','ip_id','patient_full_name','bed_name','sub_ward_id','company_name','doctor_id','department_name','created_at')->whereBetween('updated_at',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            }
            
            $response_data = [];
            foreach($results as $result)
            {
                // $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
                $addmissionDate = $result->created_at;
                if($addmissionDate > $conditionDate)
                {
                    $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                }
                else
                {
                    $ipd_bill_transaction_detail = HospitalController::old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                }
            
                $response_data[] = [
                    'appointment_number'=>$result->appointment_number,
                    'uhid' => $result->member_code,
                    'ipid' => $result->ip_id,
                    'patient_name'=>$result->patient_full_name,
                    'bed'=>$result->bed_name,
                    'ward'=>$result->sub_ward_id,
                    'company'=>$result->company_name,
                    'doctor'=>$result->doctor_id,
                    'department'=>$result->department_name,
                    'doa'=>$result->created_at,
                    'hospital_amount'=>$ipd_bill_transaction_detail['totalHospitalServiceCharge'],
                    'hospital_discount'=>$ipd_bill_transaction_detail['totalHospitalDiscount'],
                    'pharmacy_amount'=>$ipd_bill_transaction_detail['totalPharmacyCharge'],
                    'pharmacy_discount'=>$ipd_bill_transaction_detail['totalPharmacyDiscountAmt'],
                    'bill_amount'=>$ipd_bill_transaction_detail['totalNetCharge'],
                    'paid_amount'=>$ipd_bill_transaction_detail['totalPaidAmount'],
                    'refund_amount'=>$ipd_bill_transaction_detail['totalRefundAmount'],
                    'write_off_amount'=>$ipd_bill_transaction_detail['write_of_amount'],
                    'outstanding_amount'=>$ipd_bill_transaction_detail['totalDueAmount'],
                ];   
            }
            return view('ipd/ipd_clearance',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'response_data'=>$response_data]);
        }
        else
        {
            $response_data = [];
            return view('ipd/ipd_clearance',['results'=>$results,'page_data'=>$page_data,'response_data'=>$response_data]);
        }
    }
    function ipd_clearance(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = DB::table('ipd_consultations as ipd')
                ->select([
                    'ipd.appointment_number',
                    'ipd.member_code',
                    'ipd.ip_id',
                    'ipd.patient_full_name',
                    'ipd.bed_name',
                    'ipd.sub_ward_id',
                    'ipd.company_name',
                    'ipd.doctor_id',
                    'ipd.department_name',
                    'ipd.created_at',

                    // TPA Columns — only active record
                    'tpa.caseId',
                    'tpa.claimId',
                ])
                ->leftJoin('mediclaim_tpa_trackers as tpa', function ($join) {
                    $join->on('tpa.ipid', '=', 'ipd.ip_id')
                        ->where('tpa.cancel_status', '=', 0); // Only active
                })
                ->where('ipd.status', 3);

            // Filters
            if (!empty($post_data['company_id'])) {
                $query->where('ipd.company_id', $post_data['company_id']);
            }
            if (!empty($post_data['department_id'])) {
                $query->where('ipd.department_id', $post_data['department_id']);
            }
            if (!empty($post_data['ipid'])) {
                $query->where('ipd.ip_id', $post_data['ipid']);
            }

            if (!empty($post_data['ipid'])) {
            $results = $query->orderBy('ipd.id', 'DESC')->get();
            } else {
                $results = $query->whereBetween('ipd.updated_at',[$from_date,$to_date])
                                ->orderBy('ipd.id', 'DESC')
                                ->get();
            }
            
            $response_data = [];
            foreach($results as $result)
            {
                // $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
                $addmissionDate = $result->created_at;
                if($addmissionDate > $conditionDate)
                {
                    $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                }
                else
                {
                    $ipd_bill_transaction_detail = HospitalController::old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($result->ip_id, $result->member_code);
                }
            
                $response_data[] = [
                    'appointment_number'=>$result->appointment_number,
                    'uhid' => $result->member_code,
                    'ipid' => $result->ip_id,
                    'patient_name'=>$result->patient_full_name,
                    'bed'=>$result->bed_name,
                    'ward'=>$result->sub_ward_id,
                    'company'=>$result->company_name,
                    'doctor'=>$result->doctor_id,
                    'department'=>$result->department_name,
                    'doa'=>$result->created_at,
                    'caseId'=>$result->caseId,
                    'claimId'=>$result->claimId,
                    'hospital_amount'=>$ipd_bill_transaction_detail['totalHospitalServiceCharge'],
                    'hospital_discount'=>$ipd_bill_transaction_detail['totalHospitalDiscount'],
                    'pharmacy_amount'=>$ipd_bill_transaction_detail['totalPharmacyCharge'],
                    'pharmacy_discount'=>$ipd_bill_transaction_detail['totalPharmacyDiscountAmt'],
                    'bill_amount'=>$ipd_bill_transaction_detail['totalNetCharge'],
                    'paid_amount'=>$ipd_bill_transaction_detail['totalPaidAmount'],
                    'refund_amount'=>$ipd_bill_transaction_detail['totalRefundAmount'],
                    'write_off_amount'=>$ipd_bill_transaction_detail['write_of_amount'],
                    'outstanding_amount'=>$ipd_bill_transaction_detail['totalDueAmount'],
                ];   
            }
            return view('ipd/ipd_clearance',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data,'response_data'=>$response_data]);
        }
        else
        {
            $response_data = [];
            return view('ipd/ipd_clearance',['results'=>$results,'page_data'=>$page_data,'response_data'=>$response_data]);
        }
    }
    function ipd_bill_clearance_payment(Request $request,$bill_no)
    {
        $bill_no = str_replace('_','/',$bill_no);
        $page_data = get_current_page_data();
        $row = IPD_Consultation::where(['appointment_number'=>$bill_no,'status'=>3])->first();
        $conditionDate = date("Y-m-d 00:00:00", strtotime('28-01-2023'));
        $addmissionDate = $row->created_at;
        if($addmissionDate > $conditionDate)
        {
            $ipd_bill_transaction_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($row->ip_id, $row->member_code);
        }
        else
        {
            $ipd_bill_transaction_detail = HospitalController::old_get_ipd_current_ipd_bill_amount_by_ipid_uhid($row->ip_id, $row->member_code);
        }
        
        return view('ipd/ipd_bill_clearance_payment',['row'=>$row,'page_data'=>$page_data,'ipd_bill_transaction_detail'=>$ipd_bill_transaction_detail]);
    }
    function order_sheet(Request $request)
    {
        $page_data = get_current_page_data();
         if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['from_date']));
            // $query = IPD_bed_transfer::query();
            // if($post_data['ipid'] != '')
            // {
            //     $query->where(['ipid'=>$post_data['ipid']]);
            // }
            // if($post_data['uhid'] != '')
            // {
            //     $query->where(['uhid'=>$post_data['uhid']]);
            // }
            
            $results = [];//$query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('ipd/order_sheet',['results'=>$results,'page_data'=>$page_data]);
        }
        else
        {
            $results = [];
            return view('ipd/order_sheet',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function ipd_expense(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['store_url'] = '';
        return view('ipd/ipd_expense',['page_data'=>$page_data]);
    }
    function icd_entry(Request $request)
    {
        $page_data = get_current_page_data();
        $patientData = [];
        $page_data['icdEntry'] = [];
        $page_data['diagnostic'] = IpdFinalDiagnostic::where('status',1)->get();
        if($post_data = $request->all())
        {
            $page_data['patient'] = get_ipd_discharge_patient_by_ipid($post_data['ipid']);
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
                        'discharge_status'=>get_mrd_discharge_types_by_id($page_data['patient']->discharge_type_id)->name,
                    ];
                    $page_data['icdEntry'] = IpdIcdEntry::where(['ipid'=>$post_data['ipid']])->get();
                    return view('ipd/icd_entry',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData]);
                }
                else
                {
                    return redirect()->back()->with('error','Invalid Patient or Patient not Discharge Yet.');
                }
            }
            if($post_data['storeData']==true)
            {
                $sessionCode = Session::get('sessionCode');
                $carts = DB::table('ipd_icd_entry_session_carts')->where(['sessionId'=>$sessionCode])->get();
                foreach($carts as $cart)
                {
                    $page_data['patient'] = get_ipd_discharge_patient_by_ipid($post_data['ipid']);
                    $db = new IpdIcdEntry;
                    $db->ipid = $page_data['patient']->ip_id;
                    $db->uhid = $page_data['patient']->member_code;
                    $db->status = 1;
                    $db->center_code = Auth()->User()->center_code;
                    $db->created_by_id = Auth()->User()->id;
                    $db->created_by_name = Auth()->User()->name;
                    $db->time_stamp = time();
                    $db->ipd_final_diagnostic_id = $cart->ipd_final_diagnostic_id;
                    $db->diagno_code = $cart->diagno_code;
                    $db->diagno_name = $cart->diagno_name;
                    $db->save();
                }
                DB::table('ipd_icd_entry_session_carts')->where(['sessionId'=>$sessionCode])->delete();
                return redirect('ipd/transaction/icd-entry')->with('success','Data Inserted Successfully');
            }
        }
        else
        {
            return view('ipd/icd_entry',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData]);
        }
    }
    function store_icdentry_into_session(Request $request)
    {
        $diagnosticId = $request->get('diagnosticId');
        $diagnostic = IpdFinalDiagnostic::where('id',$diagnosticId)->first();
        if($sessionCode = $request->session()->get('sessionCode'))
        {
            $sessionCode = $request->session()->get('sessionCode');
        }
        else
        {
            $sessionCode = $request->session()->put('sessionCode', mt_rand(00000000,99999999));
            $sessionCode = $request->session()->get('sessionCode');
        }
        $db = new IpdIcdEntrySessionCart;
        $db->sessionId =  $sessionCode;
        $db->ipd_final_diagnostic_id = $diagnostic->id;
        $db->diagno_code = $diagnostic->code;
        $db->diagno_name = $diagnostic->name;
        $db->save();
        echo "Data Inserted Successfully";
    }
    function remove_diagnostic_cart_item(Request $request)
    {
        $diagnosticId = $request->get('request_id');
        IpdIcdEntrySessionCart::where(['id'=>$diagnosticId])->delete();
        echo "Data Deleted Successfully";
    }
    function remove_session_cart_item(Request $request)
    {
        $sessionCode = $request->session()->get('sessionCode');
        IpdIcdEntrySessionCart::where(['sessionId'=>$sessionCode])->delete();
        return redirect('ipd/transaction/icd-entry');
    }
    function modify_discharge_patient(Request $request,$type='')
    {
        $page_data = get_current_page_data();
        $patientData = [];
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
                    return view('ipd/re_open_patient',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData,'type'=>$type]);
                }
                else
                {
                    return redirect()->back()->with('error','Invalid Patient or Patient not Discharge Yet.');
                }
            }
            if($post_data['storeData']==true)
            {
                // dd($page_data['patient']);
                if($post_data['modify_status']=='change-discharge-date')
                {
                    $validated = $request->validate([
                        'discharge_date' => 'required',
                        'modify_status' => 'required',
                    ]);
                }
                if($post_data['modify_status']=='re-open')
                {
                    $validated = $request->validate([
                        're_open_patient' => 'required',
                        'modify_status' => 'required',
                    ]);
                    $dischargeStatus = ($post_data['re_open_patient']=='Active') ? 1 : 3;
                }
                $ipd_wallet_balance = $page_data['patient']->ipd_wallet_balance;
                if($post_data['modify_status']=='adjust-bill')
                {
                    $validated = $request->validate([
                        'adjuest_bill_amount' => 'required',
                        'modify_status' => 'required',
                    ]);
                    $ipd_wallet_balance = $ipd_wallet_balance + (-$post_data['adjuest_bill_amount']);
                }
                
                ##########  insert data into ipd discharge patient modify
                $insDb = new IpdDischargePatientModify; 
                $insDb->ipid = $post_data['ipid'];
                $insDb->uhid = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->member_code;
                $insDb->modify_status = $post_data['modify_status'];
                $insDb->old_discharge_status = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->status;
                $insDb->old_discharge_date = get_ipd_consultations_selected_row_by_ipid($post_data['ipid'])->updated_at;
                $insDb->new_discharge_status = $dischargeStatus;
                $insDb->new_discharge_date = $post_data['discharge_date'];
                // $insDb->ipd_wallet_balance = ipd_wallet_balance;
                $insDb->center_code = Auth()->User()->center_code;
                $insDb->created_by_id = Auth()->User()->id;
                $insDb->created_by_name = Auth()->User()->name;
                $insDb->time_stamp = time();
                $insDb->save();
                ##########  update ipd patient data
                if($post_data['modify_status']=='change-discharge-date')
                {
                    $time = date('H:i:s');
                    $new_discharge_date = date("Y-m-d $time", strtotime($post_data['discharge_date']));
                    $ipdUp['updated_at'] = $new_discharge_date;
                    $ipdUp['update_timestamp'] = strtotime($new_discharge_date);
                }
                if($post_data['modify_status']=='re-open')
                {
                    $ipdUp['status'] = $dischargeStatus;
                }
                if($post_data['modify_status']=='adjust-bill')
                {
                    $ipdUp['ipd_wallet_balance'] = $ipd_wallet_balance;
                }
                IPD_Consultation::where(['ip_id'=>$post_data['ipid']])->update($ipdUp);
                return redirect('ipd/transaction/modify-discharge-patient/'.$type)->with('success','Data Update Successfully');
            }
        }
        else
        {
            return view('ipd/re_open_patient',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData,'type'=>$type]);
        }
    }
    function pdf_test()
    {
        $dompdf = new Dompdf();
        $pdf_view = PDF::loadview('pdf_test');
        $name_pdf = time();
        return $pdf_view->download($name_pdf.".pdf");
    }

    function ipd_patient_cancelled_payments(Request $request)
    {
        $page_data = get_current_page_data();
        $patientData = []; $post_data['cancellationId'] = [];
        if($post_data = $request->all())
        {
            
            $page_data['results'] = Hospital_payment_cancellation::where(['opid_ipid'=>$post_data['ipid']])->get();
            $page_data['patient'] = get_ipd_consultation_row_by_ipid($post_data['ipid']);
            if($post_data['SearchPatient']==true)
            {
                if(count($page_data['results'])>0)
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
                    return view('ipd/ipd_patient_cancelled_payments',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData,'type'=>$type]);
                }
                else
                {
                    return redirect()->back()->with('error','Invalid Patient.');
                }
            }
            if($post_data['storeData']==true)
            {
                if(count($post_data['cancellationId'])>0)
                {
                    foreach($post_data['cancellationId'] as $cancellationId)
                    {
                        $row = Hospital_payment_cancellation::where(['opid_ipid'=>$post_data['ipid'],'id'=>$cancellationId])->first();
                        if($row)
                        {
                            DB::table('ipd_transactions')->where(['ipid'=>$row->opid_ipid,'receipt_no'=>$row->receipt_no,'credit_amount'=>$row->amount,'reason'=>'Add Balance'])->update(['status'=>0]);
                        }
                    }
                    return redirect()->back()->with('success','Receipt Cancelled Successfully.');
                }
                else
                {
                    return redirect()->back()->with('error','Receipt Not Selected.');
                }
            }
        }
        else
        {
            return view('ipd/ipd_patient_cancelled_payments',['page_data'=>$page_data, 'post_data'=>$post_data,'patientData'=>$patientData,'type'=>$type]);
        }
    }  
    function estimate_generator(Request $request)
    {
        $page_data = array("page_title" => "IPD Services", "page_url" => "ipd/transaction/estimate-generator",'store_url'=>'store-ipd-services');
        $results = MasterIPDController::get_admitted_patient_by_user_type();
        $page_data['billing_heads'] = DB::table('billing_head_masters')->select('id','name')->where(['status'=>1])->get();
        $page_data['service_heads'] = DB::table('service_heads')->select('id','name')->where(['status'=>1])->get();
        $page_data['doctors'] = DB::table('members')->where(['status'=>1,'member_role'=>1])->get();
        return view('ipd/estimate_generator',['results'=>$results,'page_data'=>$page_data]);
    }
    function store_estimate_generator(Request $request)
    {
        if($post_data = $request->all())
        {
            $validated = $request->validate([
                'uhid' => 'required',
            ]);
            $transaction_qry = DB::transaction(function () use ($request, $post_data,$response) {
                // get patient details
                $patientQry = get_patient_by_patient_code($post_data['uhid']);
                // get ipd addmission details
                // get ipd services session cart details
                $ipd_service_session_id = Session::get('ipd_service_session_id');
                $ipd_cart_qry = DB::table('ipd_service_session_carts')->where(['session_id'=>$ipd_service_session_id])->get();
                $receipt_no = $recpt_no = get_today_order_id('EST/REC', 'ipd_services');
                // get ipd patient company details
                $company_query = get_company_by_id($patientQry->scheme_id);
                if($company->dependent==NULL || $company->dependent=='')
                {
                    $company_id = $patientQry->scheme_id;
                }
                else
                {
                    $company_id = $company->dependent;
                }
                // get ipd mediclaim tpa tracker details
                
                if($patientQry==true)
                {
                    foreach($ipd_cart_qry as $ipd_service_cart)
                    {
                        ##########  variable for insert data in ipd service cart.
                        $cart_order_id = time().$i++;
                       
                        ##########  insert data in ipd services cart table
                        $cart_db = new IPD_service_cart;
                        $cart_db->receipt_no = $recpt_no;
                        $cart_db->order_id =  $cart_order_id;
                        $cart_db->uhid = $post_data['uhid'];
                        $cart_db->billing_head_id = $ipd_service_cart->billing_head_id;
                        $cart_db->service_head_id = $ipd_service_cart->service_head_id;
                        $cart_db->service_master_id = get_service_master($ipd_service_cart->service_master_id)->sm_code ? get_service_master($ipd_service_cart->service_master_id)->sm_code : $ipd_service_cart->service_master_id;
                        $cart_db->ward_master_id = 15;
                        $cart_db->doctor_code = $ipd_service_cart->doctor_code;
                        $cart_db->qunatity = $ipd_service_cart->qunatity;
                        $cart_db->service_charge = $ipd_service_cart->service_charge;
                        $cart_db->ipd_service_charge = $ipd_service_cart->ipd_service_charge;
                        $cart_db->service_type = $patientQry->patient_type;
                        $cart_db->user_id = Auth()->User()->id;
                        $cart_db->user_name = Auth()->User()->name;
                        $cart_db->center_code = Auth()->User()->center_code;
                        $cart_db->timestamp = time();
                        $cart_db->created_at = $ipd_service_cart->created_at;
                        $cart_db->updated_at = $ipd_service_cart->updated_at;
                        $cart_db->save();
                    }
                    ##########  insert data in ipd services table
                    // make qr code for opd service
                    $qr_code_name = time().mt_rand(00,99);
                    $qrcode=$qr_code_name.'.png';
                    $path= website_setting()->assets.'/qr_code/ipd_services/'.$qr_code_name.'.png';
                    QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();

                    $db_serv = new IPD_service;
                    $db_serv->receipt_no = $receipt_no;
                    $db_serv->qr_code = $qrcode;
                    $db_serv->uhid = $post_data['uhid'];
                    $db_serv->user_id = Auth()->User()->id;
                    $db_serv->user_name = Auth()->User()->name;
                    $db_serv->service_status = 2;
                    $db_serv->timestamp = time();
                    $db_serv->save();
                    
                    ########## remove ipd servce session cart
                    IPD_service_session_cart::where(['session_id'=>$ipd_service_session_id])->delete();
                    $request->session()->forget('ipd_service_session_id');
                    $receipt_no = str_replace('/','_',$receipt_no);
                    $other_url = "/ipd/transaction/estimate-generator-invoice/$receipt_no";
                    return $response = [
                        'status' => 200,
                        'msg'=> 'Patient Estimated Bill Generated Successfully.',
                        'other_url' => $other_url,
                    ];
                }
                else
                {
                    return $response = [
                        'status' => 204,
                        'msg'=> 'Invalid Patient, Patient is not Matched with Our record.',
                        'other_url' =>'',
                    ];
                }
            });
            if($transaction_qry['status']==200)
            {
                return redirect()->back()->with(['success'=>$transaction_qry['msg'],'other_url'=>$transaction_qry['other_url']]);
            }
            else
            {
                return redirect()->back()->with(['error'=>$transaction_qry['msg']]);
            }
        }
    }
    function estimate_generator_invoice(Request $request,$receipt_no)
    {
        $page_data = get_current_page_data();
        $receipt_no = str_replace('_','/',$receipt_no);
        $page_data['ipd_service'] = IPD_service::where(['receipt_no'=>$receipt_no])->first();
        $page_data['ipd_services_cart'] = IPD_service_cart::where(['receipt_no'=>$receipt_no])->get();
        $result = DB::table('patients')->where(['patient_code'=>$page_data['ipd_service']->uhid])->first();
        return view('ipd/estimate_generator_invoice',['page_data'=>$page_data,'result'=>$result]);
    }

    public function getBedAvailability()
    {
        try {
            // Get all wards (departments) that have bed statuses today
            $wardsWithBeds = DB::table('ipd_bed_statuses as ibs')
                ->join('ward_masters as wm', 'wm.id', '=', 'ibs.ward_id')
                ->select('ibs.ward_id', 'wm.name as ward_name')
                ->whereDate('ibs.created_at', \Carbon\Carbon::today())
                ->where('ibs.status','!=',2)
                ->groupBy('ibs.ward_id', 'wm.name')
                ->orderBy('wm.name')
                ->get();

            $dashboardData = [];

            foreach ($wardsWithBeds as $ward) {
                // Get all beds for this ward (department) for today
                $bedsData = DB::table('ipd_bed_statuses as ibs')
                    ->join('bed_masters as bm', 'bm.id', '=', 'ibs.bed_id')
                    ->join('sub_wards as sw','sw.id','=','bm.sub_ward_id')
                    ->leftJoin('ipd_consultations as ic', function($join) {
                        $join->on('ic.id', '=', 'ibs.ipid')
                            ->where('ic.status', 1); // Active patients only
                    })
                    ->select(
                        'sw.name as sw_name',
                        'bm.id as bed_id',
                        'bm.bed_number as bed_number',
                        'ibs.status as bed_status',
                        'ic.patient_full_name',
                        'ic.ip_id',
                        'ic.consultation_type',
                        'ic.created_at'
                    )
                    ->where('ibs.ward_id', $ward->ward_id)
                    ->where('ibs.status','!=',2)
                    ->whereDate('ibs.created_at', \Carbon\Carbon::today())
                    ->orderBy('bm.bed_number')
                    ->get();

                // Initialize counters
                $totalBeds = $bedsData->count();
                $occupiedCount = 0;
                $availableCount = 0;
                $reservedCount = 0;
                
                // Format beds data
                $bedsFormatted = [];
                
                foreach ($bedsData as $bed) {
                    // Map status: 0=Vacant, 1=Occupied, 2=Reserved
                    $status = 'Available';
                    
                    switch ($bed->bed_status) {
                        case 1:
                            $status = 'Available'; // Vacant
                            $availableCount++;
                            break;
                        case 0:
                            $status = 'Occupied';
                            $occupiedCount++;
                            break;
                        // case 2:
                        //     $status = 'Reserved';
                        //     $reservedCount++;
                            break;
                        default:
                            $status = 'Available';
                            $availableCount++;
                    }
                    
                    // Calculate duration for occupied beds
                    $duration = null;
                    if ($bed->created_at && $status == 'Occupied') {
                        $days = \Carbon\Carbon::parse($bed->created_at)->diffInDays(\Carbon\Carbon::now());
                        if ($days == 0) {
                            $duration = 'Today';
                        } elseif ($days == 1) {
                            $duration = '1 day';
                        } else {
                            $duration = $days . ' days';
                        }
                    }
                    $consultationType = ($bed->consultation_type == 'internal') ? 'U' : 'R';
                    $bedsFormatted[] = [
                        'id' => $bed->bed_id,
                        'bed_number' => $bed->bed_number ?? 'N/A',
                        'status' => $status,
                        'ward_name' => $ward->ward_name,
                        'sw_name' => $bed->sw_name,
                        'patient_name' => ($status == 'Occupied') ? $bed->patient_full_name : null,
                        'ipid' => ($status == 'Occupied') ? $bed->ip_id : null,
                        'consultation_type' => ($bed->consultation_type==true) ? $consultationType : '',
                        'duration' => $duration
                    ];
                }
                

                // Calculate others (reserved, maintenance, cleaning)
                $othersCount = $reservedCount;

                // Add department (ward) data
                $dashboardData[] = [
                    'name' => $ward->ward_name,
                    'total' => $totalBeds,
                    'available' => $availableCount,
                    'occupied' => $occupiedCount,
                    'others' => $othersCount,
                    'beds' => $bedsFormatted
                ];
            }
            // echo "<pre>";print_r($dashboardData);

            return response()->json([
                'success' => true,
                'data' => $dashboardData,
                'timestamp' => \Carbon\Carbon::now()->toDateTimeString()
            ]);

        } catch (\Exception $e) {
            \Log::error('Bed Availability Error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch bed availability data',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
       
    
}
