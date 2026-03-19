<?php 
    error_reporting(0);
    // use QRCode;
    use App\Http\Controllers\HospitalController;
    use Illuminate\Support\Facades\Crypt;
    use Illuminate\Support\Str;
    use Carbon\Carbon;
    
    #########################################################################
    ####################    function for all modules     ####################
    #########################################################################
    function global_encryptString($variable)
    {
        return Crypt::encryptString($variable);
    }
    function get_row_with_where_condition_with_selected_column($table_name,$where_condition,$column_name)
    {
        return DB::table($table_name)->select($column_name)->where($where_condition)->first();
    }
    function get_row_with_where_condition($table_name, $where_condition)
    {
        return DB::table($table_name)->where($where_condition)->first();
    }
    function get_row_with_where_id_and_timestamp($table_name,$id,$timestamp)
    {
        return DB::table($table_name)->where(['id'=>$id,'timestamp'=>$timestamp])->first();
    }
    function get_active_record_array_results($table_name)
    {
        return DB::table($table_name)->where(['status'=>1])->get();
    }
    function get_array_results($table_name)
    {
        return DB::table($table_name)->get();
    }
    function where_conditions($parameters)
    {
        print_r($parameters);
    }
    function for_genrate_qr_code($qr_code_name,$qrcode,$qr_code_path)
    {
        $path= website_setting()->assets.'/qr_code/'.$qr_code_path.'/'.$qr_code_name.'.png';
        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
    }
    function global_pagination()
    {
        return 1000;
    }
    function send_mobile_sms($mob,$msg)
    {
        // $sms_url = http://sms.bulksmsind.in/v2/sendSMS?username=unitedtext&message=testmesg&sendername=UMCITY&smstype=TRANS&numbers=9580671499&apikey=a88270ad-1c9d-4a08-9b40-fbf842a80741
        // $userName = 'unitedtext';
        // $apiKey = 'a88270ad-1c9d-4a08-9b40-fbf842a80741';
        // $senderName = 'UMCITY';
        $userName = 'uniremedy';
        $apiKey = 'b247b2e8-fa35-4165-8786-5bbfa542e520';
        $senderName = 'UNIRMS';
        $message = urlencode($msg);
        // $url = "http://sms.bulksmsind.in/v2/sendSMS?username=unitedtext&message=testmessage&sendername=UMCITY&smstype=TRANS&numbers=9336121949&apikey=a88270ad-1c9d-4a08-9b40-fbf842a80741";
        $url = "http://sms.bulksmsind.in/v2/sendSMS?username=$userName&message=$message&sendername=$senderName&smstype=TRANS&numbers=$mob&apikey=$apiKey";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL,$url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        //curl_setopt($ch, CURLOPT_PROXY, $proxy); // $proxy is ip of proxy server
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $httpCode = curl_getinfo($ch , CURLINFO_HTTP_CODE); // this results 0 every time
        $response = curl_exec($ch);

        if ($response === false) 
            $response = curl_error($ch);
        $res= stripslashes($response);
        // print_r($res);
        curl_close($ch);
       
    }
    function get_archive_data($data,$ApiUrl)
    {
        $email = 'umc@gmail.com'; $password = 'Umc@123';

        ########## get token useing email & password
        $credientialData = [
            'email' => $email,
            'password'=> $password,
        ];
        $url = "http://127.0.0.1:8989/api/client/login";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($credientialData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL,$url);
        
        $result=curl_exec($ch);
        curl_close($ch);
        $json_data = json_decode($result, true);
        ##########  return response token
        $token = $json_data['token'];
        
        ########## send data with url api
        $postData = json_encode($data);
        
      
        $api_key = '4A4FQ9Y-N57MV3V-MQ8ZHED-20J8C09';
        $headers = array(
        "accept: application/json",
        "Authorization: Bearer $token",
        "Content-Type: application/json"
        );
        $url = "http://127.0.0.1:8989/api/client/".$ApiUrl;
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL,$url);
        
        $result=curl_exec($ch);
        curl_close($ch);
        $response_data = json_decode($result, true);
        // echo $response_data['message'];
        // echo "<pre>";print_r($response_data);
        // die();
        return @$response_data['data'];
        
        
    }
    function check_search_date($from_date,$to_date)
    {
        $condition_date = date("Y-m-d 00:00:00", strtotime('30-06-2023'));
        if($from_date<=$condition_date)
        {
            return "success";
        }
        else
        {
            return "failed";
        }
        // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
        // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
    }
    function get_array_from_lab_custome_table_with_all_conditions($selectedColumns,$whereCondition,$tableName,$groupBy,$orderBy)
    {
       
        $email = 'umc@gmail.com'; $password = 'Umc@123';

        ########## get token useing email & password
        $credientialData = [
            'email' => $email,
            'password'=> $password,
        ];
        $url = "http://127.0.0.1:8989/api/client/login";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($credientialData));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL,$url);
        
        $result=curl_exec($ch);
        curl_close($ch);
        $json_data = json_decode($result, true);
        ##########  return response token
        $token = $json_data['token'];
        $data['whereCondition'] = $whereCondition;
        $data['tableName'] = $tableName;
        $data['groupBy'] = $groupBy;
        $data['orderBy'] = $orderBy;
        $data['selectedColumns'] = $selectedColumns;
        ########## send data with url api
        $postData = json_encode($data);
        //  print_r($whereCondition); die();
      
        $api_key = '4A4FQ9Y-N57MV3V-MQ8ZHED-20J8C09';
        $headers = array(
        "accept: application/json",
        "Authorization: Bearer $token",
        "Content-Type: application/json"
        );
        $url = "https://archive.hospicares.in/api/client/laboratory/get-array-from-lab-custome-table-with-all-conditions";
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL,$url);
        
        $result=curl_exec($ch);
        curl_close($ch);
        $response_data = json_decode($result, true);
        // // echo $response_data['message'];
        // echo "<pre>";print_r($response_data);
        // die();
        return @$response_data['data'];
    }
    function old_send_mobile_sms($mob,$msg)
    {
            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,"http://msg.icloudsms.com/rest/services/sendSMS/sendGroupSms?AUTH_KEY=9c135cab8c2f1452503440db201a9d61&message=$msg&senderId=DOCTSB&routeId=1&mobileNos=$mob&smsContentType=unicode");
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            // //curl_setopt($ch, CURLOPT_PROXY, $proxy); // $proxy is ip of proxy server
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            // curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            // curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            // $httpCode = curl_getinfo($ch , CURLINFO_HTTP_CODE); // this results 0 every time
            // $response = curl_exec($ch);
            // if ($response === false) 
            //     $response = curl_error($ch);
            // $res= stripslashes($response);
            // //print_r($response);
            // curl_close($ch);
    }
    function nmc_client_details()
    {
        $client_id = "Xfdffe56bc2b864d8b89ea43bc301e240c0Qw";
        $secret_key = "d1mhXcTfns0Wx";
        $hfidABDM = 'IN0910029740';//'IN0710000001';
        $data = ['client_id' => $client_id, 'secret_key' =>$secret_key, 'hfidABDM' => $hfidABDM];
        return $data;
    }
    function global_hospital_image()
    {
        return website_setting()->assets.'/assets/img/United_medicity.png';
    }
    function global_hospital_address()
    {
        return website_setting()->assets.'/assets/img/hospital_address.jpg';
    }
    function global_pharmacy_image()
    {
        return website_setting()->assets.'/assets/img/pharmacy_header.png';
    }
    function get_global_qr_code_path($path)
    {
        return $path;
    }
    function str_replace_global($variable)
    {
        return str_replace('/','',str_replace(')','',str_replace('(','',str_replace('-','',str_replace('&','',str_replace(',','',str_replace('#','',str_replace('$','',str_replace('@','',str_replace(' ','',strtolower(@$variable)))))))))));
    }
    function calculate_number_of_days_between_two_dates($from_date, $to_date)
    {
        $now = strtotime($to_date);
        $your_date = strtotime($from_date);
        $datediff  = $now - $your_date;
        $number_of_days =  floor($datediff / (60 * 60 * 24));
        return $number_of_days +1;
    }
    // fucntion for date patttern
    function date_time_patterns($date_for_match)
    {
        $patterns = array(
            'Y'           =>'/^[0-9]{4}$/',
            'Y-m'         =>'/^[0-9]{4}(-|\/)([1-9]|0[1-9]|1[0-2])$/',
            'Y-m-d'       =>'/^[0-9]{4}(-|\/)([1-9]|0[1-9]|1[0-2])(-|\/)([1-9]|0[1-9]|[1-2][0-9]|3[0-1])$/',
            'Y-m-d H'     =>'/^[0-9]{4}(-|\/)([1-9]|0[1-9]|1[0-2])(-|\/)([1-9]|0[1-9]|[1-2][0-9]|3[0-1])\s(0|[0-1][0-9]|2[0-4])$/',
            'Y-m-d H:i'   =>'/^[0-9]{4}(-|\/)([1-9]|0[1-9]|1[0-2])(-|\/)([1-9]|0[1-9]|[1-2][0-9]|3[0-1])\s(0|[0-1][0-9]|2[0-4]):?(0|[0-5][0-9]|60)$/',
            'Y-m-d H:i:s' =>'/^[0-9]{4}(-|\/)([1-9]|0[1-9]|1[0-2])(-|\/)([1-9]|0[1-9]|[1-2][0-9]|3[0-1])\s(0|[0-1][0-9]|2[0-4]):?((0|[0-5][0-9]):?(0|[0-5][0-9])|6000|60:00)$/',
        );
        return preg_match($patterns['Y-m-d H:i:s'], $date_for_match);
    }
    function store_data_in_hospital_service_transactions($data)
    {
        dd($data);
    }
    function get_hospital_receipt_last_insert_row()
    {
        $search = "UMHMR";
        $qry = DB::table('hospital_transactions')->select('id','order_receipt_no')->where('order_receipt_no', 'LIKE', '%'.$search.'%')->orderBy('id','desc')->first();
        if($qry==true)
        {
            $last_row =  substr($qry->order_receipt_no, 5, 20);
            $last_row = $last_row+1;
        }
        else
        {
            $last_row = 1;
        }
        
        return $autoIncrement = "UMHMR".str_pad($last_row,4,"0",STR_PAD_LEFT);
    }
    function get_uuid()
    {
        return Str::uuid()->toString();
    }
    function check_name_in_results_with_id($table_name,$where_condition,$name_condition)
    {
        return DB::table($table_name)->where($where_condition)->where($name_condition)->first();
    }
    function upload_image($request_file,$file_name,$path,$width,$height)
    {
        $image = $request_file;
        $input['imagename'] = $file_name;
        $destinationPath = public_path('/'.$path);
        $img = Image::make($image->path());
        $img->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
        })->save($destinationPath.'/'.$input['imagename']);
        $destinationPath = public_path('/images');
        $image->move($destinationPath, $input['imagename']);
    }
    function getDateOfBirthByYYMMDD($years,$months,$days) {
        // Create a Carbon instance for the current date
        $currentDate = Carbon::now();

        // Subtract the age from the current date
        $dateOfBirth = $currentDate->subYears($years)->subMonths($months)->subDays($days);

        // Format the date of birth
        return $formattedDob = $dateOfBirth->format('Y-m-d');

        // return response()->json([
        //     'date_of_birth' => $formattedDob
        // ]);
    }
    function calculateAge($dob) {
        $dob = new DateTime($dob);
        $now = new DateTime();
        $age = $now->diff($dob);
        return [
            'years' => $age->y.' Years',
            'months' => $age->m.' Months',
            'days' => $age->d.' Days'
        ];
    }
    #########################################################################
    function website_setting()
    {
        return DB::table('website_settings')->where(['status'=>1])->first();
    }
    function website_setting_with_selected_column()
    {
        return DB::table('website_settings')->select('code')->where(['status'=>1])->first();
    }
    
    function get_id_type_by_id($id)
    {
        return DB::table('id_types')->where(['id'=>$id])->first();
    }
    function get_company_by_id($cid)
    {
        return DB::table('tpa_masters')->where(['id'=>$cid])->first();
    }
    function get_blood_group_id($id)
    {
        return DB::table('blood_groups')->where(['id'=>$id])->first();
    }
    function get_member_by_code($member_code)
    {
        return DB::table('members')->where(['member_code'=>$member_code])->first();
    }
    function get_member_by_id($id)
    {
        return DB::table('members')->where(['id'=>$id])->first();
    }
    function get_member_detail_by_member_id($id)
    {
        return DB::table('member_details')->where(['member_id'=>$id])->first();
    }
    function get_designation_master_id($id)
    {
        return DB::table('designation_masters')->where(['id'=>$id])->first();
    }
    function get_hospital_sub_department_by_id($id)
    {
        return DB::table('hospital_sub_departments')->where(['id'=>$id])->first();
    }
    function get_doctor_unit_by_id($id)
    {
        return DB::table('doctor_units')->where(['id'=>$id])->first();
    }
    function get_sub_ward_by_id($id)
    {
        return DB::table('sub_wards')->where(['id'=>$id])->first();
    }
    function get_bed_by_id($id)
    {
        return DB::table('bed_masters')->where(['id'=>$id])->first();
    }
    function get_patient_by_patient_code($patient_code)
    {
        return DB::table('patients')->where(['patient_code'=>$patient_code])->first();
    }
    function get_patient_selected_row_by_patient_code($patient_code)
    {
        return DB::table('patients')->select('title','first_name','middle_name','last_name','patient_code','age','gender_id','guardian_name','local_address','mobile')->where(['patient_code'=>$patient_code])->first();
    }
    function get_gender_by_id($id)
    {
        return DB::table('genders')->where(['id'=>$id])->first();
    }
    function get_maritals_by_id($id)
    {
        return DB::table('maritals')->where(['id'=>$id])->first();
    }
    function get_religions_by_id($id)
    {
        return DB::table('religions')->where(['id'=>$id])->first();
    }

    function get_consultation_type($id)
    {
        return DB::table('consultation_types')->where(['id'=>$id])->first();
    }
    function get_referral_types($id)
    {
        return DB::table('referral_types')->where(['id'=>$id])->first();
    }
    function get_referral_by_masters($id)
    {
        return DB::table('referral_by_masters')->where(['id'=>$id])->first();
    }
    function get_referral_by_masters_by_code($member_code)
    {
        return DB::table('referral_by_masters')->where(['member_code'=>$member_code])->first();
    }
    function get_bank_master_by_id($id)
    {
        return DB::table('bank_masters')->where(['id'=>$id])->first();
    }
    function get_payment_type_by_id($id)
    {
        return DB::table('payment_types')->where(['id'=>$id])->first();
    }
    function get_billing_head($id)
    {
        return DB::table('billing_head_masters')->where('id',$id)->first();
    }
    function get_billing_head_master_by_name($name)
    {
        return DB::table('billing_head_masters')->where('name',$name)->first();
    }
    function get_service_head($id)
    {
        return DB::table('service_heads')->where('id',$id)->first();
    }
    function get_link_modules_by_id($id)
    {
        return DB::table('link_modules')->where('id',$id)->first();
    }
    function get_service_master($id)
    {
        return DB::table('service_masters')->where('id',$id)->first();
    }
    function get_service_master_code($code)
    {
        return DB::table('service_masters')->where('sm_code',$code)->first();
    }
    function get_ward_master_by_id($id)
    {
        return DB::table('ward_masters')->where('id',$id)->first();
    }
    function get_ward_master_by_name($name)
    {
        return DB::table('ward_masters')->where('name',$name)->first();
    }
    function get_ph_unit_masters($id)
    {
        return DB::table('ph_unit_masters')->where('id',$id)->first();
    }
    function get_ph_item_type_masters($id)
    {
        return DB::table('ph_item_type_masters')->where('id',$id)->first();
    }
    function get_ph_company_masters($company_code)
    {
        return DB::table('ph_company_masters')->where('company_code',$company_code)->first();
    }
    function get_ph_packageing_masters($id)
    {
        return DB::table('ph_packageing_masters')->where('id',$id)->first();
    }
    function get_ph_item_master($id)
    {
        return DB::table('ph_item_masters')->where('id',$id)->first();
    }
    function get_ph_item_master_by_code($item_code)
    {
        return DB::table('ph_item_masters')->where('item_code',$item_code)->first();
    }
    function get_ph_packageing_master($id)
    {
        return DB::table('ph_packageing_masters')->where('id',$id)->first();
    }
    function get_ph_vendor_master($id)
    {
        return DB::table('ph_vendor_masters')->where('id',$id)->first();
    }
    function get_ph_batch_by_item_id($id)
    {
        return DB::table('ph_grn_batches')->where('item_id',$id)->first();
    }
    function get_ph_batch_by_batch_no_batch_id($batch_no)
    {
        return DB::table('ph_grn_batches')->where(['batch_no'=>$batch_no])->first();
    }
    function get_country_by_id($id)
    {
        return DB::table('countries')->where('id',$id)->first();
    }
    function get_state_by_id($id)
    {
        return DB::table('states')->where('id',$id)->first();
    }
    function get_city_by_id($id)
    {
        return DB::table('cities')->where('id',$id)->first();
    }
    function get_area_with_pin_code_by_id($id)
    {
        return DB::table('post_with_pin_tbl')->where('id',$id)->first();
    }
    function get_user_by_id($id)
    {
        return DB::table('users')->where('id',$id)->first();
    }
    function get_user_by_id_with_selected_column($id)
    {
        return DB::table('users')->select('id','name','mobile')->where('id',$id)->first();
    }
    function get_users_array()
    {
        return DB::table('users')->where('status',1)->get();
    }
    function get_ph_item_type_master_by_id($id)
    {
        return DB::table('ph_item_type_masters')->where('id',$id)->first();
    }
    function get_ph_company_master_by_id($code)
    {
        return DB::table('ph_company_masters')->where('company_code',$code)->first();
    }
    function get_ph_packageing_master_by_id($id)
    {
        return DB::table('ph_packageing_masters')->where('id',$id)->first();
    }
    function get_ph_category_master_by_id($id)
    {
        return DB::table('ph_category_masters')->where('id',$id)->first();
    }
    function get_ph_schedule_drugs_by_id($id)
    {
        return DB::table('ph_schedule_drugs')->where('id',$id)->first();
    }
    function get_ph_intra_store_by_id($id)
    {
        return DB::table('ph_intra_stores')->where('id',$id)->first();
    }
    function get_ph_intra_store_by_code($id)
    {
        return DB::table('ph_intra_stores')->where('id',$id)->first();
    }
    function get_ph_ven_master_by_id($id)
    {
        return DB::table('ph_ven_masters')->where('id',$id)->first();
    }
    function get_ph_drug_type_by_id($id)
    {
        return DB::table('ph_drug_types')->where('id',$id)->first();
    }
    function get_ph_discount_type_by_id($id)
    {
        return DB::table('ph_discount_types')->where('id',$id)->first();
    }
    function get_ph_generic_master_by_id($id)
    {
        return DB::table('ph_generic_masters')->where('id',$id)->first();
    }
    function ph_intra_stores_by_id($id)
    {
        return DB::table('ph_intra_stores')->where('id',$id)->first();
    }
    function get_ipd_consultations_by_id($ipid)
    {
        return DB::table('ipd_consultations')->where('ip_id',$ipid)->first();
    }
    function get_ipd_consultations_selected_row_by_ipid($ipid)
    {
        return DB::table('ipd_consultations')->select('id','appointment_number','ip_id','member_code','company_id','sub_ward_id','discharge_bill_no','member_code','department_id','department_name','created_at','updated_at','discharge_type_id','status','patient_full_name','ipd_wallet_balance','doctor_id','update_timestamp','consultation_type','company_name')->where('ip_id',$ipid)->first();
    }
    function get_opd_consultations_by_id($opid)
    {
        return DB::table('opd_consultations')->where('op_id',$opid)->first();
    }
    function get_opd_consultations_selected_row_by_opid($opid)
    {
        return DB::table('opd_consultations')->select('op_id','company_id','doctor_id','member_code','department_id','consultation_type','payable_amt','paid_amount','consultation_fee','discount_amount','created_at','bill_no','pending_amount','id')->where('op_id',$opid)->first();
    }
    function get_opd_consultations_ipd_consultation_by_id_by_type($ipid_opid, $patient_type)
    {
        if($patient_type=='ipd')
        {
            $result_row = DB::table('ipd_consultations')->select('bed_name','first_name','middle_name','last_name','sub_ward_id','department_name','department_id','company_id','company_name','bed_id','age','doctor_id','member_code','gender','status','created_at')->where('ip_id',$ipid_opid)->first();
            $bed_name = @$result_row->bed_name;
            $patient_name = @$result_row->first_name.' '.@$result_row->middle_name.' '.@$result_row->last_name;
            $ward_id = get_sub_ward_by_id(@$result_row->sub_ward_id)->ward_master_id;
            $ward_name = get_ward_master_by_id($ward_id)->name;
            $sub_ward_id = @$result_row->sub_ward_id;
            $sub_ward_name = @get_sub_ward_by_id($result_row->sub_ward_id)->name;
            $department_name = @$result_row->department_name;
            $company_name = @$result_row->company_name;
            $company_id = $result_row->company_id;
        }
        if($patient_type=='opd')
        {
            $result_row = DB::table('opd_consultations')->select('first_name','middle_name','last_name','department_id','company_id','age','doctor_id','member_code','gender','status','created_at')->where('op_id',$ipid_opid)->first();
            $bed_name = '';
            $patient_name = @$result_row->first_name.' '.@$result_row->middle_name.' '.@$result_row->last_name;
            $ward_id = 14;
            $sub_ward_id = 14;
            $sub_ward_name = 'OPD Ward';
            $ward_name = 'OPD Ward';
            $department_name = get_hospital_sub_department_by_id(@$result_row->department_id)->name;
            $company_name = @get_company_by_id($result_row->company_id)->credit_compay;
            $company_id = $result_row->company_id;
        }
        if($result_row==true)
        {
            $response = [
                'doa' => @$result_row->created_at,
                'patient_name'=> $patient_name,
                'age' => @$result_row->age,
                'company_id'=> $company_id,
                'company_name'=> $company_name,
                'doctor_code'=> @$result_row->doctor_id,
                'doctor_name'=> @get_member_by_code($result_row->doctor_id)->first_name.' '.@get_member_by_code($result_row->doctor_id)->middle_name.' '.@get_member_by_code($result_row->doctor_id)->last_name,
                'department_id' => @$result_row->department_id,
                'department_name' => $department_name,
                'patient_address' => @get_patient_by_patient_code($result_row->member_code)->local_address,
                'sub_ward_id'=>$sub_ward_id,
                'sub_ward_name' => $sub_ward_name,
                'ward_id' => $ward_id,
                'ward_name' => $ward_name,
                'bed_id'=> @$result_row->bed_id,
                'bed_name'=> $bed_name,
                'id'=>$ipid_opid,
                'uhid' => $result_row->member_code,
                'gender'=> @get_gender_by_id($result_row->gender)->name,
                'message'=>'valid patient',
                'patient_status'=>$result_row->status,
                'status'=>200,
            ];
        }
        else
        {
            $response = [
                'message'=>'Invalid Patient',
                'status'=>201
            ];
        }
        
        return $response;
    }
    function get_opd_ipd_active_service_cart_by_id_by_type($ipid_opid, $patient_type)
    {
        if($patient_type=='ipd')
        {
            $carts = DB::table('ipd_service_carts')->where(['ipid'=>$ipid_opid,'cancellation_receipt_no'=>null])->get();
        }
        if($patient_type=='opd')
        {
            $carts = DB::table('opd_service_carts')->where(['opid'=>$ipid_opid,'cancellation_receipt_no'=>null])->get();
        }
        return $carts;
    }
    function get_opd_service_bill_receipt_detail($id,$timeStmp)
    {
        return $hospital_transaction =  HospitalController::get_opd_service_bill_receipt_detail($id, $timeStmp);
    }
    function get_post_with_pin_by_id($id)
    {
        return DB::table('post_with_pin_tbl')->where('id',$id)->first();
    }
    // function get_ipd_consultations_by_id($ipid)
    // {
    //     return DB::table('opd_consultations')->where('ip_id',$ipid)->first();
    // }
    ##########  get mrd rows
    function mrd_get_discharge_type_by_code($code)
    {
        return DB::table('mrd_discharge_types')->where('code',$code)->first();
    }
    function get_mrd_drug_advances_by_id($id)
    {
        return DB::table('mrd_drug_advances')->where('id',$id)->first();
    }
    function get_mrd_discharge_types_by_id($id)
    {
        return DB::table('mrd_discharge_types')->where('id',$id)->first();
    }
    ##########  get mediclaim rows
    function get_mediclaim_define_groups_row_by_code($group_code)
    {
        return DB::table('mediclaim_define_groups')->where('group_code',$group_code)->first();
    }
    function get_mediclaim_package_heads_row_by_id($id)
    {
        return DB::table('mediclaim_package_heads')->where('id',$id)->first();
    }
    function get_mediclaim_define_packages_row_by_id($id)
    {
        return DB::table('mediclaim_define_packages')->where('id',$id)->first();
    }
    function get_mediclaim_surgical_package_row_by_id($id)
    {
        return DB::table('mediclaim_surgical_packages')->where('id',$id)->first();
    }
    function get_surgical_package_masters_row_by_id($id)
    {
        return DB::table('surgical_package_masters')->where('id',$id)->first();
    }
    function get_surgical_package_masters_row_by_code($code)
    {
        return DB::table('surgical_package_masters')->where('code',$code)->first();
    }
    function get_surgical_package_masters_row_by_name($name)
    {
        return DB::table('surgical_package_masters')->where('name',$name)->first();
    }
    function get_hospital_room_master_by_id($id)
    {
        return DB::table('hospital_room_masters')->where('id',$id)->first();
    }
    function get_complain_type_master_by_id($id)
    {
        return DB::table('complain_type_masters')->where('id',$id)->first();
    }
    ##########  get hospital rows by id, code or name etc. ##########
    ########################################################################
                ////////// get array of tables  //////////
    ########################################################################
    function array_sub_department()
    {
        return DB::table('hospital_sub_departments')->where('status',1)->get();
    }
    function array_genders()
    {
        return DB::table('genders')->where('status',1)->get();
    }
    function get_array_sub_wards()
    {
        return DB::table('sub_wards')->where('status',1)->get();
    }
    function get_ph_vendor()
    {
        return DB::table('ph_vendor_masters')->where('status',1)->get();
    }
    function get_mrd_chief_complains()
    {
        return DB::table('mrd_chief_complains')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_present_complaints()
    {
        return DB::table('mrd_present_complaints')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_medical_histories()
    {
        return DB::table('mrd_medical_histories')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_surgical_histories()
    {
        return DB::table('mrd_surgical_histories')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_family_histories()
    {
        return DB::table('mrd_family_histories')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_local_examinations()
    {
        return DB::table('mrd_local_examinations')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_treatment_givens()
    {
        return DB::table('mrd_treatment_givens')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_advance_on_discharges()
    {
        return DB::table('mrd_advance_on_discharges')->orderBy('name')->where('status',1)->get();
    }
    function get_mrd_discharge_types()
    {
        return DB::table('mrd_discharge_types')->where('status',1)->get();
    }
    function get_mrd_drug_advice()
    {
        return DB::table('mrd_drug_advances')->where('status',1)->get();
    }
    function get_active_companys()
    {
        return DB::table('tpa_masters')->orderBy('credit_compay')->where(['status'=>1])->get();
    }
    function get_active_ward_masters()
    {
        return DB::table('ward_masters')->where(['status'=>1])->get();
    }
    function get_active_doctors()
    {
        return DB::table('members')->where(['status'=>1])->get();
    }
    function convertnumberTowords($num)
    {

        $ones = array(
        0 =>"ZERO",
        1 => "ONE",
        2 => "TWO",
        3 => "THREE",
        4 => "FOUR",
        5 => "FIVE",
        6 => "SIX",
        7 => "SEVEN",
        8 => "EIGHT",
        9 => "NINE",
        10 => "TEN",
        11 => "ELEVEN",
        12 => "TWELVE",
        13 => "THIRTEEN",
        14 => "FOURTEEN",
        15 => "FIFTEEN",
        16 => "SIXTEEN",
        17 => "SEVENTEEN",
        18 => "EIGHTEEN",
        19 => "NINETEEN",
        "014" => "FOURTEEN"
        );
        $tens = array( 
        0 => "ZERO",
        1 => "TEN",
        2 => "TWENTY",
        3 => "THIRTY", 
        4 => "FORTY", 
        5 => "FIFTY", 
        6 => "SIXTY", 
        7 => "SEVENTY", 
        8 => "EIGHTY", 
        9 => "NINETY" 
        ); 
        $hundreds = array( 
        "HUNDRED", 
        "THOUSAND", 
        "MILLION", 
        "BILLION", 
        "TRILLION", 
        "QUARDRILLION" 
        ); /*limit t quadrillion */
        $num = number_format($num,2,".",","); 
        $num_arr = explode(".",$num); 
        $wholenum = $num_arr[0]; 
        $decnum = $num_arr[1]; 
        $whole_arr = array_reverse(explode(",",$wholenum)); 
        krsort($whole_arr,1); 
        $rettxt = ""; 
        foreach($whole_arr as $key => $i)
        {
            while(substr($i,0,1)=="0")
            $i=substr($i,1,5);
            if($i < 20)
            { 
                /* echo "getting:".$i; */
                $rettxt .= $ones[$i]; 
            }
            else
            if($i < 100)
            { 
                if(substr($i,0,1)!="0")  $rettxt .= $tens[substr($i,0,1)]; 
                if(substr($i,1,1)!="0") $rettxt .= " ".$ones[substr($i,1,1)]; 
            }
            else
            { 
                if(substr($i,0,1)!="0") $rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0]; 
                if(substr($i,1,1)!="0")$rettxt .= " ".$tens[substr($i,1,1)]; 
                if(substr($i,2,1)!="0")$rettxt .= " ".$ones[substr($i,2,1)]; 
            } 
            if($key > 0)
            { 
                $rettxt .= " ".$hundreds[$key]." "; 
            }
        } 
        if($decnum > 0)
        {
            $rettxt .= " and ";
            if($decnum < 20)
            {
                $rettxt .= $ones[$decnum];
            }
            else
            if($decnum < 100)
            {
                $rettxt .= $tens[substr($decnum,0,1)];
                $rettxt .= " ".$ones[substr($decnum,1,1)];
            }
        }
        return strtoupper($rettxt);
    }
    function get_discount_amount($paid_amt, $dis_type_amt, $discount_type)
    {
        if($discount_type=='percent')
        {
            $net_dis_amt = $paid_amt * $dis_type_amt /100;
        }
        if($discount_type=="fixed")
        {
            $net_dis_amt = $dis_type_amt;
        }
        return $net_dis_amt;
    }
    ###########################################################################################
                ################### function for controllers  ###################
    ###########################################################################################
    function get_current_page_data()
    {
        return array("page_title" => get_current_page_name(), "page_url" => get_current_page_url(),'search_url'=>get_current_page_url(),"store_url"=>get_role_module_action_rows('store'));
    }
    ########## function for get role module actions
    function get_role_module_action_rows($name)
    {   
        //echo get_current_page_id();
        return DB::table('role_module_actions')->where(['role_module_id'=>Session::get('role_module_id'),'name'=>$name])->first();
    }
    function get_current_page_url()
    {
        return Session::get('role_module_route_link'); //$request->session()->forget('role_module_route_link');
    }
    function get_current_page_id()
    {
        return Session::get('role_module_id');
    }
    function get_current_page_name()
    {
        return Session::get('role_module_name');
    }
    function store_ph_counter_accounts($user_id, $user_name,$wallet_balance, $order_type, $order_receipt_no, $transacton_type, $credit_amt, $debit_amt, $balance, $remarks,$payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no)
    {
        $ins_db['user_id'] = $user_id;
        $ins_db['user_name'] = $user_name;
        $ins_db['counter_collection_id'] = '';
        $ins_db['counter_statement_no'] = '';
        $ins_db['order_id'] = $user_id.time();
        $ins_db['order_type'] = $order_type;
        $ins_db['order_receipt_no'] = $order_receipt_no;
        $ins_db['transacton_type'] = $transacton_type;
        $ins_db['credit'] = round($credit_amt);
        $ins_db['debit'] = round($debit_amt);
        $ins_db['balance'] = round($balance);
        $ins_db['remarks'] = $remarks;
        $ins_db['payment_mode'] = $payment_mode;
        $ins_db['bank_id'] = $bank_id;
        $ins_db['cheque_date'] = $cheque_date;
        $ins_db['check_number'] = $check_number;
        $ins_db['online_payment_type_id'] = $online_payment_type_id;
        $ins_db['online_card_number'] = $online_card_number;
        $ins_db['online_bank_id'] = $online_bank_id;
        $ins_db['online_reference_no'] = $online_reference_no;
        $ins_db['created_at'] = date('Y-m-d H:i:s');
        $ins_db['updated_at'] = date('Y-m-d H:i:s');
        $ins_db['timestamp'] = time();
        DB::table('ph_counter_accounts')->insert($ins_db);
    }
    function update_user_wallet($user_id,$user_name,$balance)
    {
        DB::table('users')->where(['id'=>$user_id,'name'=>$user_name])->update(['wallet_balance'=>round($balance)]);
    }
    function user_pharmacy_balance($payment_mode, $transaction_type, $paid_amount)
    {
        
        if($transaction_type=='credit')
        {
            if($payment_mode == 'Cash')
            {
                $dbUp['wallet_balance'] = Auth()->User()->wallet_balance + $paid_amount;
                $dbUp['pharmacy_cash'] = Auth()->User()->pharmacy_cash + $paid_amount;
                $dbUp['pharmacy_cheque'] = Auth()->User()->pharmacy_cheque;
                $dbUp['pharmacy_online'] = Auth()->User()->pharmacy_online;
                $dbUp['pharmacy_total'] = Auth()->User()->pharmacy_total + $paid_amount;
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash + $paid_amount;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection + $paid_amount;
            }
            if($payment_mode == 'Cheque')
            {
                $dbUp['wallet_balance'] = Auth()->User()->wallet_balance + $paid_amount;
                $dbUp['pharmacy_cash'] = Auth()->User()->pharmacy_cash;
                $dbUp['pharmacy_cheque'] = Auth()->User()->pharmacy_cheque + $paid_amount;
                $dbUp['pharmacy_online'] = Auth()->User()->pharmacy_online;
                $dbUp['pharmacy_total'] = Auth()->User()->pharmacy_total + $paid_amount;
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque + $paid_amount;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection + $paid_amount;
            }
            if($payment_mode == 'Online')
            {
                $dbUp['wallet_balance'] = Auth()->User()->wallet_balance + $paid_amount;
                $dbUp['pharmacy_cash'] = Auth()->User()->pharmacy_cash;
                $dbUp['pharmacy_cheque'] = Auth()->User()->pharmacy_cheque;
                $dbUp['pharmacy_online'] = Auth()->User()->pharmacy_online + $paid_amount;
                $dbUp['pharmacy_total'] = Auth()->User()->pharmacy_total + $paid_amount;
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online + $paid_amount;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection + $paid_amount;
            }
        }
        if($transaction_type=='debit')
        {
            if($payment_mode == 'Cash')
            {
                $dbUp['wallet_balance'] = Auth()->User()->wallet_balance - $paid_amount;
                $dbUp['pharmacy_cash'] = Auth()->User()->pharmacy_cash - $paid_amount;
                $dbUp['pharmacy_cheque'] = Auth()->User()->pharmacy_cheque;
                $dbUp['pharmacy_online'] = Auth()->User()->pharmacy_online;
                $dbUp['pharmacy_total'] = Auth()->User()->pharmacy_total - $paid_amount;
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash - $paid_amount;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection - $paid_amount;
            }
            if($payment_mode == 'Cheque')
            {
                $dbUp['wallet_balance'] = Auth()->User()->wallet_balance - $paid_amount;
                $dbUp['pharmacy_cash'] = Auth()->User()->pharmacy_cash;
                $dbUp['pharmacy_cheque'] = Auth()->User()->pharmacy_cheque - $paid_amount;
                $dbUp['pharmacy_online'] = Auth()->User()->pharmacy_online;
                $dbUp['pharmacy_total'] = Auth()->User()->pharmacy_total - $paid_amount;
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque - $paid_amount;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection - $paid_amount;
            }
            if($payment_mode == 'Online')
            {
                $dbUp['wallet_balance'] = Auth()->User()->wallet_balance - $paid_amount;
                $dbUp['pharmacy_cash'] = Auth()->User()->pharmacy_cash;
                $dbUp['pharmacy_cheque'] = Auth()->User()->pharmacy_cheque;
                $dbUp['pharmacy_online'] = Auth()->User()->pharmacy_online - $paid_amount;
                $dbUp['pharmacy_total'] = Auth()->User()->pharmacy_total - $paid_amount;
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online - $paid_amount;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection - $paid_amount;
            }
        }
        DB::table('users')->where(['id'=>Auth()->User()->id])->update($dbUp);
    }
    function old_user_pharmacy_balance($payment_mode, $transaction_type, $paid_amount)
    {
        
        if($transaction_type=='credit')
        {
            if($payment_mode == 'Cash')
            {
                $dbUp['wallet_balance'] = round(Auth()->User()->wallet_balance + $paid_amount);
                $dbUp['pharmacy_cash'] = round(Auth()->User()->pharmacy_cash + $paid_amount);
                $dbUp['pharmacy_cheque'] = round(Auth()->User()->pharmacy_cheque);
                $dbUp['pharmacy_online'] = round(Auth()->User()->pharmacy_online);
                $dbUp['pharmacy_total'] = round(Auth()->User()->pharmacy_total + $paid_amount);
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash + $paid_amount;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection + $paid_amount;
            }
            if($payment_mode == 'Cheque')
            {
                $dbUp['wallet_balance'] = round(Auth()->User()->wallet_balance + $paid_amount);
                $dbUp['pharmacy_cash'] = round(Auth()->User()->pharmacy_cash);
                $dbUp['pharmacy_cheque'] = round(Auth()->User()->pharmacy_cheque + $paid_amount);
                $dbUp['pharmacy_online'] = round(Auth()->User()->pharmacy_online);
                $dbUp['pharmacy_total'] = round(Auth()->User()->pharmacy_total + $paid_amount);
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque + $paid_amount;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection + $paid_amount;
            }
            if($payment_mode == 'Online')
            {
                $dbUp['wallet_balance'] = round(Auth()->User()->wallet_balance + $paid_amount);
                $dbUp['pharmacy_cash'] = round(Auth()->User()->pharmacy_cash);
                $dbUp['pharmacy_cheque'] = round(Auth()->User()->pharmacy_cheque);
                $dbUp['pharmacy_online'] = round(Auth()->User()->pharmacy_online + $paid_amount);
                $dbUp['pharmacy_total'] = round(Auth()->User()->pharmacy_total + $paid_amount);
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online + $paid_amount;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection + $paid_amount;
            }
        }
        if($transaction_type=='debit')
        {
            if($payment_mode == 'Cash')
            {
                $dbUp['wallet_balance'] = round(Auth()->User()->wallet_balance - $paid_amount);
                $dbUp['pharmacy_cash'] = round(Auth()->User()->pharmacy_cash - $paid_amount);
                $dbUp['pharmacy_cheque'] = round(Auth()->User()->pharmacy_cheque);
                $dbUp['pharmacy_online'] = round(Auth()->User()->pharmacy_online);
                $dbUp['pharmacy_total'] = round(Auth()->User()->pharmacy_total - $paid_amount);
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash - $paid_amount;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection - $paid_amount;
            }
            if($payment_mode == 'Cheque')
            {
                $dbUp['wallet_balance'] = round(Auth()->User()->wallet_balance - $paid_amount);
                $dbUp['pharmacy_cash'] = round(Auth()->User()->pharmacy_cash);
                $dbUp['pharmacy_cheque'] = round(Auth()->User()->pharmacy_cheque - $paid_amount);
                $dbUp['pharmacy_online'] = round(Auth()->User()->pharmacy_online);
                $dbUp['pharmacy_total'] = round(Auth()->User()->pharmacy_total - $paid_amount);
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque - $paid_amount;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection - $paid_amount;
            }
            if($payment_mode == 'Online')
            {
                $dbUp['wallet_balance'] = round(Auth()->User()->wallet_balance - $paid_amount);
                $dbUp['pharmacy_cash'] = round(Auth()->User()->pharmacy_cash);
                $dbUp['pharmacy_cheque'] = round(Auth()->User()->pharmacy_cheque);
                $dbUp['pharmacy_online'] = round(Auth()->User()->pharmacy_online - $paid_amount);
                $dbUp['pharmacy_total'] = round(Auth()->User()->pharmacy_total - $paid_amount);
                $dbUp['pharmacy_total_cash'] = Auth()->User()->pharmacy_total_cash ;
                $dbUp['pharmacy_total_cheque'] = Auth()->User()->pharmacy_total_cheque;
                $dbUp['pharmacy_total_online'] = Auth()->User()->pharmacy_total_online - $paid_amount;
                $dbUp['pharmacy_total_collection'] = Auth()->User()->pharmacy_total_collection - $paid_amount;
            }
        }
        DB::table('users')->where(['id'=>Auth()->User()->id])->update($dbUp);
    }
    function store_batch_transactions($transaction_type,$transaction_id,$batch_id,$batch_no,$item_id,$item_name,$item_unit,$category,$ptr,$mrp,$exp_date,$add_date,$add_time,$credit_qty,$debit_qty,$balance_qty)
    {
        $ins_db['transaction_type'] = $transaction_type;
        $ins_db['transaction_id'] = $transaction_id;
        $ins_db['batch_id'] = $batch_id;
        $ins_db['batch_no'] = $batch_no;
        $ins_db['item_id'] = $item_id;
        $ins_db['item_name'] = $item_name;
        $ins_db['item_unit'] = $item_unit;
        $ins_db['category'] = $category;
        $ins_db['ptr'] = $ptr;
        $ins_db['mrp'] = $mrp;
        $ins_db['exp_date'] = $exp_date;
        $ins_db['add_date'] = $add_date;
        $ins_db['add_time'] = $add_time;
        $ins_db['credit_qty'] = $credit_qty;
        $ins_db['debit_qty'] = $debit_qty;
        $ins_db['balance_qty'] = $balance_qty;
        $ins_db['timestamp'] = time();
        DB::table('ph_batch_transactions')->insert($ins_db);
    }
    function store_ph_department_wise_stocks($item_id,$item_name,$batch_id,$batch_no,$item_unit,$item_tax, $discount_percent, $discount_amount, $ptr, $mrp, $exp_date, $balance_qty, $today_date)
    {
        $ins_db['item_id'] = $item_id;
        $ins_db['item_name'] = $item_name;
        $ins_db['batch_id'] = $batch_id;
        $ins_db['batch_no'] = $batch_no;
        $ins_db['item_unit'] = $item_unit;
        $ins_db['item_tax'] = $item_tax;
        $ins_db['discount_percent'] = $discount_percent;
        $ins_db['discount_amount'] = $discount_amount;
        $ins_db['ptr'] = $ptr;
        $ins_db['mrp'] = $mrp;
        $ins_db['exp_date'] = $exp_date;
        $ins_db['loose_qty'] = $balance_qty;
        $ins_db['add_date'] = $today_date;
        $ins_db['timestamp'] = time();
        DB::table('ph_department_wise_stocks')->insert($ins_db);
    }
    function get_ph_grn_purchase_carts($batch_no,$item_id,$item_name,$exp_date)
    {
        return DB::table('ph_grn_purchase_carts')->where(['batch_no'=>$batch_no,'item_id'=>$item_id,'item_name'=>$item_name,'exp_date'=>$exp_date])->first();
    }
    function get_today_order_id($idcode, $table_name)
    {
        $start_date = date('Y-m-d').' 00:00:00'; 
        $end_date =  date('Y-m-d').' 23:59:59';
        $results = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
        if(count($results)>0)
        {
            $order_id = count($results)+1;
        }
        else
        {
            $order_id = 1;
        }
        $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
        return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        // return $idcode.'/'.date('dmy').'/000'.$order_id;
    }
    function get_last_row_increment_number($idcode, $table_name)
    {
        $result = DB::table($table_name)->orderBy('id','desc')->first();
        if($result==true)
        {
            $order_id = $result->id+1;
        }
        else
        {
            $order_id = 1;
        }
        $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
        return $idcode.''.date('dmy').''.$autoIncrement;
        // return $idcode.'/'.date('dmy').'/000'.$order_id;
    }
    function get_patient_current_uhid($idcode, $table_name)
    {
        $start_date = date('Y-m-d').' 00:00:00'; 
        $end_date =  date('Y-m-d').' 23:59:59';
        $results = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
        if(count($results)>0)
        {
            $last_row = $results = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->orderBy('id','desc')->first();
            $order_id =  ltrim(substr($last_row->patient_code,12),0)+1;
            $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
            return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        }
        else
        {
            $order_id = 1;
            $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
            return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        }
    }
    function get_patient_current_opid($idcode, $table_name)
    {
        $start_date = date('Y-m-d').' 00:00:00'; 
        $end_date =  date('Y-m-d').' 23:59:59';
        $results = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
        if(count($results)>0)
        {
            $last_row = $results = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->orderBy('id','desc')->first();
            $order_id =  ltrim(substr($last_row->op_id ,12),0)+1;
            $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
            return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        }
        else
        {
            $order_id = 1;
            $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
            return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        }
    }
    function get_patient_current_ipid($idcode, $table_name)
    {
        $start_date = date('Y-m-d').' 00:00:00'; 
        $end_date =  date('Y-m-d').' 23:59:59';
        $results = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->get();
        if(count($results)>0)
        {
            $last_row = DB::table($table_name)->where('created_at','>', $start_date)->where('created_at','<', $end_date)->orderBy('id','desc')->first();
            $order_id =  ltrim(substr($last_row->ip_id ,12),0)+1;
            $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
            return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        }
        else
        {
            $order_id = 1;
            $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
            return $idcode.'/'.date('dmy').'/'.$autoIncrement;
        }
    }
    function global_hospital_receipt_no()
    {
        $receipt_code = website_setting()->hospital_receipt_code;
        $receipt_no = website_setting()->hospital_receipt_no;
        return $receipt_code.str_pad($receipt_no,5,"0",STR_PAD_LEFT);
    }
    function update_hospital_receipt_no()
    {
        $receipt_no = website_setting()->hospital_receipt_no+1;
        DB::table('website_settings')->where(['status'=>1])->update(['hospital_receipt_no'=>$receipt_no]);
    }
    function global_hospital_bill_no()
    {
        $bill_code = website_setting()->hospital_bill_code;
        $bill_no = website_setting()->hospital_bill_no;
        return $bill_code.str_pad($bill_no,5,"0",STR_PAD_LEFT);
    }
    
    function update_hospital_bill_no()
    {
        $bill_no = website_setting()->hospital_bill_no + 1;
        // echo $bill_no; die();
        DB::table('website_settings')->where(['status'=>1])->update(['hospital_bill_no'=>$bill_no]);
    }
    function global_hospital_pharmacy_receipt_no()
    {
        $receipt_code = website_setting()->pharmacy_receipt_code;
        $receipt_no = website_setting()->pharmay_receipt_no;
        return $receipt_code.str_pad($receipt_no,5,"0",STR_PAD_LEFT);
    }
    function update_hospital_pharmacy_receipt_no()
    {
        $receipt_no = website_setting()->pharmay_receipt_no+1;
        DB::table('website_settings')->where(['status'=>1])->update(['pharmay_receipt_no'=>$receipt_no]);
    }
    function global_hospital_pharmacy_bill_no()
    {
        $receipt_code = website_setting()->pharmacy_bill_code;
        $receipt_no = website_setting()->pharmacy_bill_no;
        return $receipt_code.str_pad($receipt_no,5,"0",STR_PAD_LEFT);
    }
    function update_hospital_pharmacy_bill_no()
    {
        $receipt_no = website_setting()->pharmacy_bill_no+1;
        DB::table('website_settings')->where(['status'=>1])->update(['pharmacy_bill_no'=>$receipt_no]);
    }
    function get_active_users_with_select_option()
    {
        $users = get_users_array();
        $output = '<select class="form-control" name="user_id">';
        foreach($users as $user){
        $output .= '
            <option value="'.$user->id.'">'.$user->name.'</option>';
        }
        $output .= '</select>';
        return $output;
    }
    function get_last_number_of_table_row($table_name,$prfix_code,$start_number_of_zero=5)
    {
        $results = DB::table($table_name)->get();
        if(count($results)>0)
        {
            $order_id = count($results)+1;
        }
        else
        {
            $order_id = 1;
        }
        return $prfix_code.str_pad($order_id, $start_number_of_zero, "0", STR_PAD_LEFT);
    }

    ###############################################################################
        ################### function for admin ########################
    ###############################################################################
    ##########  function for expense
    function get_expense_head_by_id($id)
    {
        return DB::table('expense_heads')->where('id',$id)->first();
    }
    ##########  function for expense
    function get_admin_ph_is_department_issue_schemes_by_id($id)
    {
        return DB::table('admin_manage_ph_i_s_department_issue_schemes')->where('id',$id)->first();
    }
    ###############################################################################
        ################### function for opd ########################
    ###############################################################################
    function get_patlent_selected_rows_by_patient_code($patient_code)
    {
        return DB::table('patients')->select('patient_code','title','first_name','middle_name','last_name','age','mobile','local_address','patient_type')->where(['patient_code'=>$patient_code])->first();
    }
    function get_patlent_selected_rows_by_member_code($member_code)
    {
        return DB::table('members')->select('member_code','first_name','middle_name','last_name')->where(['member_code'=>$member_code])->first();
    }
    function get_member_selected_rows_by_member_code($member_code)
    {
        return DB::table('members as m')
        ->select('m.id','m.member_code','m.first_name','m.middle_name','m.last_name','m.current_salary','m.incentive_percent','m.department_id',
        // get member_details table rows
        'md.personal_incentive_percent'
        )
        ->leftJoin('member_details as md','m.id','=','md.member_id')
        ->where(['m.member_code'=>$member_code])->first();
    }
    function get_opd_consultation_row_by_opid($opid)
    {
        return DB::table('opd_consultations')->where('op_id',$opid)->first();
    }
    function get_opd_service_cart_row_by_opid($order_id)
    {
        return DB::table('opd_service_carts')->where('order_id',$order_id)->first();
    }
    function get_opd_service_cart_result_by_type_id($type,$type_id,$opid,$uhid)
    {
        if($type=='receipt_no')
        {
            $where['receipt_no'] = $type_id;
            $where['opid'] = $opid;
            $where['uhid'] = $uhid;
        }
        return DB::table('opd_service_carts')->where($where)->get();
    }
    function get_opd_service_row_by_opid($type,$type_id)
    {
        if($type=='receipt_no')
        {
            $where['receipt_no'] = $type_id;
        }
        return DB::table('opd_services')->where($where)->first();
    }
    function get_chief_complain_by_id($id)
    {
        return DB::table('chief_complains')->where('id',$id)->first();
    }
    function get_opd_package_cart_by_order_id($order_id)
    {
        return DB::table('opd_package_carts')->where('order_id',$order_id)->first();
    }
    ###############################################################################
        ################### function for ipd ########################
    ###############################################################################
    function get_ipd_consultation_row_by_ipid($ipid)
    {
        return DB::table('ipd_consultations')->where('ip_id',$ipid)->first();
    }
    function get_ipd_discharge_patient_by_ipid($ipid)
    {
        return DB::table('ipd_consultations')->where(['ip_id'=>$ipid,'status'=>3])->first();
    }
    function get_ipd_patient_types_row_by_id($id)
    {
        return DB::table('ipd_patient_types')->where('id',$id)->first();
    }
    function get_ipd_service_cart_row_by_order_id($order_id)
    {
        return DB::table('ipd_service_carts')->where('order_id',$order_id)->first();
    }
    function get_ipd_provisional_diagnoses_row_by_id($id)
    {
        return DB::table('ipd_provisional_diagnoses')->where('id',$id)->first();
    }
    function get_ipd_diagnostic_types_row_by_id($id)
    {
        return DB::table('ipd_diagnostic_types')->where('id',$id)->first();
    }
    function get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid)
    {
        return $hospital_transaction =  HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid,$uhid);
    }
    function get_ipd_current_ipd_bill_by_ipid_uhid($ipid,$uhid)
    {
        return $hospital_transaction =  HospitalController::get_ipd_current_ipd_bill_by_ipid_uhid($ipid,$uhid);
    }
    function get_opd_patient_bill_by_opid_uhid($opid, $uhid)
    {
        return $opdPatientbill = HospitalController::get_opd_bill_details_by_opid_uhid($opid, $uhid);
    }
    ###############################################################################
        ################### function for laboratory ########################
    ###############################################################################
    function get_lab_unit_by_id($id)
    {
        return DB::table('lab_units')->where('id',$id)->first();
    }
    function get_lab_main_group_by_id($id)
    {
        return DB::table('lab_main_group_masters')->where('id',$id)->first();
    }
    function get_lab_sub_group_by_id($id)
    {
        return DB::table('lab_sub_group_masters')->where('id',$id)->first();
    }
    function get_lab_report_types_by_id($id)
    {
        return DB::table('lab_report_types')->where('id',$id)->first();
    }
    function get_lab_units_by_id($id)
    {
        return DB::table('lab_units')->where('id',$id)->first();
    }
    function get_lab_sample_collection_cart_by_order_id($order_id)
    {
        return DB::table('lab_sample_collection_carts')->where('order_id',$order_id)->first();
    }
    function get_lab_sample_collection_cart_by_collection_order_id($collection_order_id)
    {
        return DB::table('lab_sample_collection_carts')->where('collection_order_id',$collection_order_id)->first();
    }
    function get_lab_test_master_by_code($test_code)
    {
        return DB::table('lab_test_masters')->where('test_code',$test_code)->first();
    }
    function get_lab_sample_type_by_id($id)
    {
        return DB::table('lab_sample_types')->where('id',$id)->first();
    }
    function get_lab_antibiotic_by_id($id)
    {
        return DB::table('lab_antibiotics')->where('id',$id)->first();
    }
    function get_lab_organisms_by_id($id)
    {
        return DB::table('lab_organisms')->where('id',$id)->first();
    }
    function get_lab_test_methods_by_id($id)
    {
        return DB::table('lab_test_methods')->where('id',$id)->first();
    }

    ###############################################################################
    ################### function for ot ########################
    ###############################################################################
    function get_ot_service_by_code($code)
    {
        return DB::table('ot_services')->where('service_code',$code)->first();
    }
    function get_ot_masters_by_id($id)
    {
        return DB::table('ot_masters')->where('id',$id)->first();
    }
    function get_ot_delivery_types_by_id($id)
    {
        return DB::table('ot_delivery_types')->where('id',$id)->first();
    }
    function get_ot_birth_types_by_id($id)
    {
        return DB::table('ot_birth_types')->where('id',$id)->first();
    }
    function get_ot_ot_equipment_by_id($id)
    {
        return DB::table('ot_equipments')->where('id',$id)->first();
    }
    
    ###############################################################################
    ########################### function for pharmacy #############################
    ###############################################################################
    function get_ph_category_masters_by_id($id)
    {
        return DB::table('ph_category_masters')->where('id',$id)->first();
    }
    function update_global_ph_grn_batches_data($item_id,$batch_id, $batch_no, $pack_qty, $loose_qty)
    {
        // echo ' Item Id: '.$item_id.', Batch ID: '.$batch_id.', Batch No: '.$batch_no.', Pack Qty: '.$pack_qty.', Loose Qty: '.$loose_qty;
        // echo "<br/>";
        // // die();
        return DB::table('ph_grn_batches')->where(['item_id'=>$item_id,'id'=>$batch_id,'batch_no'=>$batch_no])->update(['sys_qty'=>$pack_qty,'loose_qty'=>$loose_qty]);
    }
    ###############################################################################
    ########################### function for store #############################
    ###############################################################################
    function get_store_store_unit_master_by_id($id)
    {
        return DB::table('store_store_unit_masters')->where('id',$id)->first();
    }
    function get_store_company_master_by_code($code)
    {
        return DB::table('store_company_masters')->where('code',$code)->first();
    }
    function get_store_item_type_master_by_code($code)
    {
        return DB::table('store_item_type_masters')->where('code',$code)->first();
    }
    function get_store_item_type_master_by_id($id)
    {
        return DB::table('store_item_type_masters')->where('id',$id)->first();
    }
    function get_store_item_master_by_id($id)
    {
        return DB::table('store_item_masters')->where('id',$id)->first();
    }
    function get_store_item_master_by_code($code)
    {
        return DB::table('store_item_masters')->where('code',$code)->first();
    }
    function get_store_vendor_type_by_code($code)
    {
        return DB::table('store_vendor_masters')->where('code',$code)->first();
    }
    function get_store_vendor_master_by_code($code)
    {
        return DB::table('store_vendor_masters')->where('code',$code)->first();
    }
    function get_store_vendor_master_by_id($id)
    {
        return DB::table('store_vendor_masters')->where('id',$id)->first();
    }
    
    function get_store_grn_batch_by_item_id($item_id)
    {
        return DB::table('store_grn_batches')->where('item_id',$item_id)->first();
    }
    function get_store_grn_batch_by_batch_no($batch_no)
    {
        return DB::table('store_grn_batches')->where('batch_no',$batch_no)->first();
    }
    function get_store_tax_masters_by_item_id($id)
    {
        return DB::table('store_tax_masters')->where('id',$id)->first();
    }
    ###############################################################################
    ########################### function for marketing ###########################
    ###############################################################################
    function get_marketing_pro_master_by_id($id)
    {
        return DB::table('marketing_pro_masters')->where('id',$id)->first();
    }
    ###############################################################################
    ########################### function for hr payroll ###########################
    ###############################################################################
    function get_category_code_by_id($id)
    {
        return DB::table('category_codes')->where('id',$id)->first();
    }
    ###############################################################################
    ########################### function for hr mediclaim #########################
    ###############################################################################
    function get_tpa_tracker_by_ipid($ipid)
    {
        return DB::table('mediclaim_tpa_trackers')->where('ipid',$ipid)->first();
    }



    ###############################################################################
    ########################### mixed functions ###########################
    ###############################################################################
    function get_today_item_stock($item_id,$item_code)
    {
        $from_date = date("Y-m-d 00:00:00", strtotime(date('Y-m-d')));
        $to_date = date("Y-m-d 23:59:59", strtotime(date('Y-m-d')));
        return DB::table('store_stock_analyses')->whereBetween('created_at',[$from_date,$to_date])->where(['item_id'=>$item_id, 'item_code'=>$item_code])->first();
        
    }
    function get_today_item_stock_with_item_id_item_code_ite_batch($item_id,$item_code,$batch_no)
    {
        $from_date = date("Y-m-d 00:00:00", strtotime(date('Y-m-d')));
        $to_date = date("Y-m-d 23:59:59", strtotime(date('Y-m-d')));
        return DB::table('store_stock_analyses')->whereBetween('created_at',[$from_date,$to_date])->where(['item_id'=>$item_id, 'item_code'=>$item_code,'batch_no'=>$batch_no])->first();
        
    }
    function get_today_department_wise_item_stock($item_id,$item_code, $department_id)
    {
        $from_date = date("Y-m-d 00:00:00", strtotime(date('Y-m-d')));
        $to_date = date("Y-m-d 23:59:59", strtotime(date('Y-m-d')));
        return DB::table('store_department_stock_analyses')->whereBetween('created_at',[$from_date,$to_date])->where(['item_id'=>$item_id, 'item_code'=>$item_code, 'department_id'=>$department_id])->first();
    }
    function get_today_department_wise_item_stock_with_batch($item_id,$item_code,$batch_no, $department_id)
    {
        $from_date = date("Y-m-d 00:00:00", strtotime(date('Y-m-d')));
        $to_date = date("Y-m-d 23:59:59", strtotime(date('Y-m-d')));
        return DB::table('store_department_stock_analyses')->whereBetween('created_at',[$from_date,$to_date])->where(['item_id'=>$item_id, 'item_code'=>$item_code,'batch_no'=>$batch_no, 'department_id'=>$department_id])->first();
        
    }
    function store_daily_pharmacy_stock()
    {
        ##########  check today stock available or not
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $current_stock = DB::table('ph_daily_stocks')->whereBetween('created_at',[$from_date,$to_date])->first();
        if($current_stock==true)
        {
            ########## if stock is available the return null
            return null;
        }
        else
        {
            ########## if stock is not available the insert data into ph_department_wise_stocks table
                ##########  get ph_grn_batches results
            $batchs = DB::table('ph_grn_batches')->select('id','item_id','item_name','batch_no','unit','category','mrp','sale_rs','loose_qty','expiry_date','ptr')->get();

            foreach($batchs as $batch)
            {
                $item = DB::table('ph_item_masters')->where(['id'=>$batch->item_id])->first();
                ########## insert data into ph_department_wise_stocks table
                // echo $batch->loose_qty;
                $pack_qty = $batch->loose_qty / $batch->unit;
                $ins['item_id'] = $batch->item_id;
                $ins['item_name'] = @$batch->item_name;
                $ins['category'] = @$item->ph_category_id;
                $ins['batch_id'] = $batch->id;
                $ins['batch_no'] = $batch->batch_no;
                $ins['unit'] = $batch->unit;
                $ins['category'] = $batch->category;
                $ins['mrp'] = $batch->mrp;
                $ins['ptr'] = $batch->ptr;
                $ins['sale_price'] = $pack_qty * $batch->mrp;
                $ins['ptr_price'] = $pack_qty * $batch->ptr;
                $ins['opening_stock_quantity'] = $batch->loose_qty;
                $ins['opening_stock_total_amount'] = $pack_qty * $batch->mrp;
                $ins['closing_quantity'] = $batch->loose_qty;
                $ins['closing_quantity_total_amount'] = $pack_qty * $batch->mrp;
                $ins['timestamp'] = time();
                $ins['current_date'] = date("d-m-Y");
                $ins['created_at'] =  date('Y-m-d H:i:s');
                $ins['updated_at'] = date('Y-m-d H:i:s');
                DB::table('ph_daily_stocks')->insert($ins);
            }
        }
    }
    function store_daily_pharmacy_intra_store_stock()
    {
        ##########  check today stock available or not
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        $current_stock = DB::table('ph_intra_store_daily_stocks')->whereBetween('created_at',[$from_date,$to_date])->first();
        if($current_stock==true)
        {
            ########## if stock is available the return null
            return null;
        }
        else
        {
            ########## if stock is not available the insert data into ph_department_wise_stocks table
                ##########  get ph_grn_batches results
            $batchs = DB::table('ph_intra_store_batch_stocks')->select('id','intra_store_id','intra_store_name','item_id','item_name','batch_no','unit','category','mrp','sale_rs','loose_qty','expiry_date','ptr')->get();

            foreach($batchs as $batch)
            {
                $item = DB::table('ph_item_masters')->select('id','ph_category_id')->where(['id'=>$batch->item_id])->first();
                ########## insert data into ph_department_wise_stocks table
                $pack_qty = $batch->loose_qty / $batch->unit;
                $ins['intra_store_id'] = $batch->intra_store_id;
                $ins['intra_store_name'] = $batch->intra_store_name;
                $ins['item_id'] = $batch->item_id;
                $ins['item_name'] = $batch->item_name;
                $ins['category'] = @$item->ph_category_id;
                $ins['batch_id'] = $batch->id;
                $ins['batch_no'] = $batch->batch_no;
                $ins['unit'] = $batch->unit;
                $ins['category'] = $batch->category;
                $ins['mrp'] = $batch->mrp;
                $ins['ptr'] = $batch->ptr;
                $ins['sale_price'] = $pack_qty * $batch->mrp;
                $ins['ptr_price'] = $pack_qty * $batch->ptr;
                $ins['opening_stock_quantity'] = $batch->loose_qty;
                $ins['opening_stock_total_amount'] = $pack_qty * $batch->mrp;
                $ins['closing_quantity'] = $batch->loose_qty;
                $ins['closing_quantity_total_amount'] = $pack_qty * $batch->mrp;
                $ins['timestamp'] = time();
                $ins['current_date'] = date("d-m-Y");
                $ins['created_at'] =  date('Y-m-d H:i:s');
                $ins['updated_at'] = date('Y-m-d H:i:s');
                DB::table('ph_intra_store_daily_stocks')->insert($ins);
            }
        }
    }
    function daily_stock_transactions()
    {
        $store_items = DB::table('store_item_masters')
                    // ->select('store_item_masters.*','store_item_masters.id as str_item_id')
                    ->leftJoin('store_grn_batches','store_item_masters.id','=','store_grn_batches.item_id')->get();
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        
        $qry = DB::table('store_stock_analyses')->whereBetween('created_at',[$from_date,$to_date])->first();
        if($qry=='')
        {
            foreach($store_items as $store_item)
            {
                if($store_item->total_quantity=='')
                {
                    $quantity = 0;
                }
                else
                {
                    $quantity = $store_item->total_quantity;
                }
                $db['item_id'] = get_store_item_master_by_code($store_item->code)->id;
                $db['item_code'] = $store_item->code;
                $db['item_name'] = $store_item->item_name;
                $db['opening_balance'] = $quantity;
                $db['today_item_stock'] = $quantity;
                $db['time_stamps'] = time();
                $db['created_at'] =  date('Y-m-d H:i:s');
                $db['updated_at'] = date('Y-m-d H:i:s');
                DB::table('store_stock_analyses')->insert($db);
            }
        }
        else
        {
            // echo "update data";
        }
    }
    function daily_department_stock_transactions()
    {
        $store_items = DB::table('store_item_masters')
                    // ->select('store_item_masters.*','store_item_masters.id as str_item_id')
                    ->leftJoin('store_grn_batches','store_item_masters.id','=','store_grn_batches.item_id')->get();
        $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        // store_department_wise_stocks 

        $qry = DB::table('store_department_stock_analyses')->whereBetween('created_at',[$from_date,$to_date])->first();
        if($qry=='')
        {
            foreach($store_items as $store_item)
            {
                if($store_item->total_quantity=='')
                {
                    $quantity = 0;
                }
                else
                {
                    $quantity = $store_item->total_quantity;
                }
                $db['item_id'] = get_store_item_master_by_code($store_item->code)->id;
                $db['item_code'] = $store_item->code;
                $db['item_name'] = $store_item->item_type_name;
                $db['opening_balance'] = $quantity;
                $db['today_item_stock'] = $quantity;
                $db['time_stamps'] = time();
                $db['created_at'] =  date('Y-m-d H:i:s');
                $db['updated_at'] = date('Y-m-d H:i:s');
                DB::table('store_department_stock_analyses')->insert($db);
            }
        }
        else
        {
            echo "update data";
        }
    }
    function delete_current_date_service()
    {
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime(date('Y-m-d')));
        $to_date = date("Y-m-d 23:59:59", strtotime(date('Y-m-d')));
        $i=0;
        $ipds = DB::table('ipd_consultations')->select('ip_id','member_code','consultation_type','company_id','sub_ward_id','bed_id','appointment_number')->where(['status'=>1])->get();
        // echo count($ipds); die();
        foreach($ipds as $ipd)
        {
            $service_masters = DB::table('service_masters')->whereIn('id',['90','91','936'])->get();
            foreach($service_masters as $service_master)
            {
                // echo $service_master->id.' - '.$service_master->sm_code.'<Br>';
                // $service_master->sm_code
                $ipd_service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$ipd->member_code,'ipid'=>$ipd->ip_id,'service_master_id'=>$service_master->sm_code])->whereBetween('created_at',[$from_date,$to_date])->get();
                // $ipd_service_carts = DB::table('ipd_service_carts')->where(['uhid'=>$ipd->member_code,'ipid'=>'IPID/150623/0028','service_master_id'=>$service_master->sm_code])->whereBetween('created_at',[$from_date,$to_date])->get();
                foreach($ipd_service_carts as $ipd_service_cart)
                {
                    if($ipd_service_cart)
                    {
                        // echo $i++.' - '.@$ipd_service_cart->id.' - '.@$ipd_service_cart->uhid.' - '.@$ipd_service_cart->ipid.' - '.@$ipd_service_cart->service_master_id.' - '.@$service_master->sm_code.' - '.@$service_master->service_name.' - '.@$ipd_service_cart->created_at.'<br>';
                        // echo $i++.' - '.@$ipd_service_cart->created_at.'<br>';
                        // echo @$ipd_service_cart->ipid.' - '.@$ipd_service_cart->service_master_id.' - '.@$service_master->sm_code.' - '.@$service_master->service_name.'<br>';
                        $updata['status'] = 6;
                        $updata['cancellation_receipt_no'] = "CAN".time().mt_rand();
                        $updata['cancellation_order_id'] = "CAN".time().mt_rand();
                        $updata['cancellation_remarks'] = "Invalid Entry";
                        $updata['cancellation_date'] = time();
                        $updata['cancellation_by_user_id'] = 1;
                        $updata['cancellation_by_user_name'] = "admin";
                        // DB::table('ipd_service_carts')->where(['id'=>$ipd_service_cart->id])->update($updata);
                    }
                }   
            }
            
        }
        
    }
    function daily_ipd_autopost_services()
    {
        // delete_current_date_service(); die();
        $yesterday =  date('Y-m-d', strtotime("-1 days"));
        $from_date = date("Y-m-d 00:00:00", strtotime($yesterday));
        $to_date = date("Y-m-d 23:59:59", strtotime($yesterday));
        // $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
        // $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
        // echo $from_date .' - '.$to_date; die();
        $receipt_module_two = 'REC'.time().mt_rand(000,999);
        $i = 0;
        $total_amt = 0;
        $service_discount_amount = 0;
        $request_module_two = get_today_order_id('REQ', 'ipd_services');
        ##########  get all admitted patient in hospital
        $ipds = DB::table('ipd_consultations')->select('ip_id','member_code','consultation_type','company_id','sub_ward_id','bed_id','appointment_number')->where(['status'=>1])->get();
        foreach($ipds as $ipd)
        {
            $i++;
            $ipid = $ipd->ip_id;
            $uhid = $ipd->member_code;
            $billNo =  $ipd->appointment_number;
            ##########  get ward master id
            $sub_ward = DB::table('sub_wards')->where(['id'=>$ipd->sub_ward_id])->first();
            ########## get bed charge, nursing charge, doctor visit charge service id
            $service_masters = DB::table('service_masters')->whereIn('id',['90','91','936'])->get();
            foreach($service_masters as $service_master)
            {
                // $company = DB::table('tpa_masters')->select('id','dependent')->where(['id'=>$ipd->company_id])->first();
                // if($company->dependent==true)
                // {
                //     $company_id = $company->dependent;
                // }
                // else
                // {
                //     $company_id = $ipd->company_id;
                // }
                // ##########  get bed charge, nursing charge, doctor visit charge as pre ward_id & company_id
                // $soc_charge = DB::table('soc_services')->where(['company_id'=>$company_id,'service_master_id'=>$service_master->id,'ward_id'=>@$sub_ward->ward_master_id])->first();
                // ##########  check soc charge is greater then 0 then insert data
                // if(@$soc_charge->soc_charge>0)
                #####################################################
                $company_id = $ipd->company_id;

                // Get bed charge, nursing charge, doctor visit charge as per ward_id & company_id
                $soc_charge = DB::table('soc_services')
                    ->where([
                        'company_id' => $company_id,
                        'service_master_id' => $service_master->id,
                        'ward_id' => @$sub_ward->ward_master_id
                    ])
                    ->first();

                // If soc_charge not found or is 0, try with dependent company
                if (!$soc_charge || empty($soc_charge->soc_charge) || $soc_charge->soc_charge == 0) {
                    $company = DB::table('tpa_masters')
                        ->select('id', 'dependent')
                        ->where(['id' => $ipd->company_id])
                        ->first();
                    
                    if ($company && !empty($company->dependent)) {
                        $dependent_company_id = $company->dependent;
                        
                        $soc_charge = DB::table('soc_services')
                            ->where([
                                'company_id' => $dependent_company_id,
                                'service_master_id' => $service_master->id,
                                'ward_id' => @$sub_ward->ward_master_id
                            ])
                            ->first();
                    }
                }

                // Check soc charge is greater than 0 then insert data
                if ($soc_charge && $soc_charge->soc_charge > 0)
                {
                    ##########  check bed charge || nursing charge || doctor visit charge inserted or not
                    $ipd_service_cart = DB::table('ipd_service_carts')->where(['uhid'=>$ipd->member_code,'ipid'=>$ipd->ip_id,'service_master_id'=>$service_master->sm_code])->whereBetween('created_at',[$from_date,$to_date])->first();
                    if($ipd_service_cart==false)
                    {
                        $recpt_no = $receipt_module_two.$i;
                        $request_id = $request_module_two.$i;
                        ##########  check patient type
                        if($ipd->consultation_type=='external')
                        {
                            $total_amt += $soc_charge->soc_charge;
                            $service_discount_type = 'percent';
                            $service_discount_type_amount = 100;
                            $cart_service_discount_type = 'percent';
                            $cart_service_discount_type_amount = 100;
                            $cart_service_discount_amount = $soc_charge->soc_charge;
                            $service_discount_amount += $soc_charge->soc_charge;
                            $service_charge = $soc_charge->soc_charge;
                        }
                        if($ipd->consultation_type=='internal')
                        {
                            $total_amt += $soc_charge->soc_charge;
                            $service_discount_type = '';
                            $service_discount_type_amount = 0;
                            $service_discount_amount = 0;
                            $cart_service_discount_type = '';
                            $cart_service_discount_type_amount = 0;
                            $cart_service_discount_amount = 0;
                            $service_charge = $soc_charge->soc_charge;

                            ##########   get ipd consulation from hospital controller
                            $ipd_consultation =  HospitalController::get_ipd_consultation($ipid,$uhid);
                            $ipd_wallet_balance = $ipd_consultation->ipd_wallet_balance;
                            ##########  insert data in ipd transaction table
                            $balance_amt = $ipd_wallet_balance + $soc_charge->soc_charge;
                            $receipt_no = $recpt_no;
                            $transaction_type = 'Debit';
                            $reason = 'IPD Service Charge';
                            $credit_amount = 0;
                            $debit_amount = $soc_charge->soc_charge;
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
                            HospitalController::insert_ipd_transactions($receipt_no, $uhid, $ipid, $transaction_type, $reason,$credit_amount, $debit_amount, $balance_amt, $remarks, $payment_mode,$bank_id,$cheque_date,$check_number,$online_payment_type_id,$online_card_number,$online_bank_id,$online_reference_no, $status, $billNo);
                            ########## update ipd wallet balance
                            $up_ipd['ipd_wallet_balance'] = $balance_amt;
                            HospitalController::update_ipd_consultation($ipid,$uhid,$up_ipd);
                        }
                        ##########  insert ipd service data 
                        // make qr code for opd service
                        $qr_code_name = time().mt_rand(00,99);
                        $qrcode=$qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/ipd_services/'.$qr_code_name.'.png';
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png();

                        $db_serv['receipt_no'] = $recpt_no;
                        $db_serv['request_id'] = $request_id;
                        $db_serv['qr_code'] = $qrcode;
                        $db_serv['uhid'] = $ipd->member_code;
                        $db_serv['ipid'] = $ipd->ip_id;
                        $db_serv['discount_percent'] = $cart_service_discount_type_amount;
                        $db_serv['discount_amount'] = $cart_service_discount_amount;
                        $db_serv['total_amt'] = $total_amt;
                        $db_serv['remarks'] = '';
                        $db_serv['service_type'] = $ipd->consultation_type;
                        $db_serv['center_code'] = '';
                        $db_serv['user_id'] = '';
                        $db_serv['user_name'] = 'Admin';
                        $db_serv['service_status'] = 1;
                        $db_serv['timestamp'] = time();
                        $db_serv['created_at'] =  date('Y-m-d H:i:s', strtotime("-1 days"));
                        $db_serv['updated_at'] = date('Y-m-d H:i:s', strtotime("-1 days"));
                        DB::table('ipd_services')->insert($db_serv);
                        
                        ##########  insert data in ipd services cart table
                        $cart_request_id = $request_id.'/'.$i++;
                        $cart_db['receipt_no'] = $recpt_no;
                        $cart_db['request_id'] = $cart_request_id;
                        $cart_db['order_id'] =  time().mt_rand(00,99).$i;
                        $cart_db['link_module_id'] = '';
                        $cart_db['link_module_name'] = '';
                        $cart_db['uhid'] = $ipd->member_code;
                        $cart_db['ipid'] = $ipd->ip_id;
                        $cart_db['company_id'] = $ipd->company_id;
                        $cart_db['billing_head_id'] = $soc_charge->billing_head_id;
                        $cart_db['service_head_id'] = $soc_charge->service_head_id;
                        $cart_db['service_master_id'] = $service_master->sm_code;
                        $cart_db['ward_master_id'] = $sub_ward->ward_master_id;
                        $cart_db['doctor_code'] = '';
                        $cart_db['qunatity'] = 1;
                        $cart_db['discount_percent'] = $cart_service_discount_type_amount;
                        $cart_db['discount_amount'] = $cart_service_discount_amount;
                        $cart_db['service_charge'] = $service_charge;
                        $cart_db['ipd_service_charge'] = $service_charge;
                        $cart_db['service_type'] = $ipd->consultation_type;
                        $cart_db['user_id'] = '';
                        $cart_db['user_name'] = 'Admin';
                        $cart_db['center_code'] = '';
                        $cart_db['timestamp'] = time();
                        $cart_db['created_at'] =  date('Y-m-d H:i:s', strtotime("-1 days"));
                        $cart_db['updated_at'] = date('Y-m-d H:i:s', strtotime("-1 days"));
                        DB::table('ipd_service_carts')->insert($cart_db);
                    }
                }
            }      
        }
    }
    function daily_auto_post_bed_status()
    {
        $beds = DB::table('bed_masters')->whereIn('status',[0,1])->get();
        foreach($beds as $bed)
        {
            $from_date = date("Y-m-d 00:00:00", strtotime(date("Y-m-d")));
            $to_date = date("Y-m-d 23:59:59", strtotime(date("Y-m-d")));
            // store_department_wise_stocks
            $qry = DB::table('ipd_bed_daily_statuses')->where(['bed_id'=>$bed->id])->whereBetween('created_at',[$from_date,$to_date])->first();
            if($qry==false)
            {
                $ipd = DB::table('ipd_consultations')->select('member_code','ip_id','bed_id','consultation_type','department_id')->where(['bed_id'=>@$bed->id,'status'=>1])->first();
                if(@$ipd->bed_id==true)
                {
                    $occupiedStatus = 'occupied';
                }
                else
                {
                    $occupiedStatus = 'vacant';
                }
                $ins_db['uhid'] = @$ipd->member_code;
                $ins_db['ipid'] = @$ipd->ip_id;
                $ins_db['department_id'] = @$ipd->department_id;
                $ins_db['floor_master_id'] = @$bed->floor_master_id;
                $ins_db['sub_ward_id'] = @$bed->sub_ward_id;
                $ins_db['bed_id'] = @$bed->id;
                $ins_db['status'] = @$occupiedStatus;
                $ins_db['patient_status'] = @$ipd->consultation_type;
                $ins_db['time_stamp'] = time();
                $ins_db['created_at'] = date('Y-m-d H:i:s');
                $ins_db['updated_at'] = date('Y-m-d H:i:s');
                DB::table('ipd_bed_daily_statuses')->insert($ins_db);
            }
        }
    }
    function send_email()
    {
        // HospitalController::send_email();
        $data = [];
        // $user['to'] = ['sandeepmail123@gmail.com','vansh@united.ac.in','karansahani98@gmail.com'];
        $user['to'] = ['karansahani98@gmail.com'];
        Mail::send('mail',$data, function($message) use ($user){
            $message->to($user['to']);
            $message->subject('Hospital Daily Collection Report');
        });
    }
    function modify_ph_counter_collections()
    {
        //echo "hello"; die();
        $counter_collections = DB::table('ph_counter_collections')
        ->where('id','>',108)
        ->get();
        $output = '
            <table class="table" style="width:100%">
              <thead>
                <tr>
                  <th scope="col">#</th>
                  <th scope="col">statment_no</th>
                  <th scope="col">user_name</th>
                  <th scope="col">from_date</th>
                  <th scope="col">to_date</th>
                  <th scope="col">bill_date</th>
                  <th scope="col">total_cash_deposit</th>
                  <th scope="col">created_at</th>
                </tr>
              </thead>
              <tbody>
               
        ';
        foreach($counter_collections as $counter_collection)
        {
            $counter_account = DB::table('ph_counter_accounts')->where(['counter_statement_no'=>$counter_collection->statment_no])->orderBy('id','asc')->first();
            if(@$counter_account->created_at)
            {
                $new_date = @date("d-m-Y H:i:s", strtotime($counter_account->created_at));
                // DB::table('ph_counter_collections')->where(['id'=>$counter_collection->id])->update(['from_date'=>$new_date]);
        $output .= '
                <tr>
                  <th scope="row">'.$counter_collection->id.'</th>
                  <th scope="row">'.$counter_collection->statment_no.'</th>
                  <th scope="row">'.$counter_collection->user_name.'</th>
                  <th scope="row">'.$counter_account->created_at.' - '.@date("d-m-Y H:i:s", strtotime($counter_account->created_at)).' - '.$counter_collection->from_date.'</th>
                  <th scope="row">'.$counter_collection->to_date.'</th>
                  <th scope="row">'.$counter_collection->bill_date.'</th>
                  <th scope="row">'.$counter_collection->total_cash_deposit.'</th>
                  <th scope="row">'.$counter_collection->created_at.'</th>
                </tr>
        ';
            }
        }
        $output .= '
               
                
              </tbody>
            </table>
        ';
        echo $output;
    }
?>

